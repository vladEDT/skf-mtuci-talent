<?php

namespace Database\Seeders;

use App\Modules\Auth\Models\User;
use App\Modules\Notification\Models\Notification;
use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Shortlist\Models\ShortlistShare;
use App\Modules\Student\Actions\GenerateResume;
use App\Modules\Student\Models\Student;
use App\Modules\Student\Support\Portfolio;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Models\VacancyApplication;
use Dompdf\Dompdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;
use RuntimeException;
use Throwable;

final class ShowcaseSeeder extends Seeder
{
    public const ACCOUNTS = ['career' => 'Сотрудник центра карьеры', 'mentor' => 'Сотрудник без дополнительных прав', 'student' => 'Подтверждённая анкета', 'pending' => 'На модерации', 'revision' => 'Нужны исправления', 'new' => 'Без анкеты', 'archive' => 'Архив'];

    public const ADMIN = 'admin@showcase.test';

    public function emptyStand(): bool
    {
        return ! User::exists() && ! Student::withTrashed()->exists() && ! MoonshineUser::exists() && ! Vacancy::exists();
    }

    private array $files = [];

    public function existing(): int
    {
        return User::whereIn('email', array_map(fn ($name) => $name.'@showcase.test', array_keys(self::ACCOUNTS)))->count();
    }

    public function canReuseStudent(): bool
    {
        if (! app()->environment('testing') && ! (config('mail.mailers.smtp.host') === 'mailpit'
            && in_array(parse_url(config('app.url'), PHP_URL_HOST), ['localhost', '127.0.0.1'], true))) {
            return false;
        }

        return $this->existing() === 1 && User::whereEmail('student@showcase.test')
            ->where('role', 'student')->whereNull('password')->doesntHave('profile')->exists();
    }

    public function valid(?string $value): bool
    {
        return $value !== null && $value === trim($value) && mb_strlen($value) >= 14 && strlen($value) <= 72;
    }

    public function run(): void
    {
        throw new RuntimeException('Используйте php artisan talent:demo, чтобы задать пароли интерактивно.');
    }

    public function install(#[\SensitiveParameter] string $staff, #[\SensitiveParameter] string $student, bool $reuseStudent = false, #[\SensitiveParameter] ?string $admin = null): void
    {
        if (! $this->valid($staff) || ! $this->valid($student) || $staff === $student) {
            throw new RuntimeException('Проверьте пароли.');
        }
        if ($admin !== null && ($reuseStudent || ! $this->valid($admin) || in_array($admin, [$staff, $student], true))) {
            throw new RuntimeException('Для администратора нужен отдельный пароль.');
        }
        $this->files = [];
        try {
            DB::transaction(function () use ($staff, $student, $reuseStudent, $admin) {
                $existing = $reuseStudent ? User::whereEmail('student@showcase.test')->lockForUpdate()->first() : null;
                if ($reuseStudent ? (! $existing || ! $this->canReuseStudent()) : $this->existing()) {
                    throw new RuntimeException('Демоадреса уже заняты. Изменения отменены.');
                }
                if ($admin !== null) {
                    $this->prepareStand($admin);
                }
                Model::withoutEvents(function () use ($staff, $student, $existing, $admin) {
                    (new DirectorySeeder)->run(backfill: $admin !== null);
                    $users = [];
                    foreach (self::ACCOUNTS as $key => $label) {
                        $manager = in_array($key, ['career', 'mentor'], true);
                        $user = $key === 'student' && $existing ? $existing : new User(['email' => $key.'@showcase.test']);
                        $user->role = $manager ? 'staff' : 'student';
                        if ($manager) {
                            $user->first_name = $key === 'career' ? 'Дарья' : 'Илья';
                            $user->last_name = $key === 'career' ? 'Романова' : 'Миронов';
                            $user->department = 'Центр карьеры';
                            $user->position = $key === 'career' ? 'Координатор стажировок' : 'Специалист';
                            $user->can_moderate = $user->can_manage_vacancies = $key === 'career';
                        }
                        $user->password = Hash::make($manager ? $staff : $student);
                        $user->saveOrFail();
                        $users[$key] = $user;
                    }
                    $profiles = $this->profiles($users);
                    $this->jobs($users, $profiles);
                    $this->lists($users, $profiles);
                    $this->history($users, $profiles[0]);
                });
            });
        } catch (Throwable $e) {
            foreach ($this->files as $file) {
                Storage::disk('local')->delete($file);
            }
            throw $e;
        }
    }

    private function prepareStand(#[\SensitiveParameter] string $password): void
    {
        if (! $this->emptyStand()) {
            throw new RuntimeException('Для полного показа нужна пустая база.');
        }
        MoonshineUser::create([
            'email' => self::ADMIN,
            'name' => 'Администратор стенда',
            'password' => Hash::make($password),
            'moonshine_user_role_id' => MoonshineUserRole::DEFAULT_ROLE_ID,
        ]);
        (new DatabaseSeeder)->profiles(function (string $path, string $contents): void {
            $disk = Storage::disk('local');
            if ($disk->exists($path) && $disk->get($path) === $contents) {
                return;
            }
            $this->write($path, $contents);
        });
    }

    private function write(string $key, string $bytes): void
    {
        $disk = Storage::disk('local');
        if ($disk->exists($key) || ! $disk->put($key, $bytes)) {
            throw new RuntimeException('Не удалось сохранить учебный документ.');
        }
        $this->files[] = $key;
    }

    private function profiles(array $users): array
    {
        $rows = [
            ['student', 'Васильева Полина Андреевна', 'БПИ-31', 'Прикладная информатика', 'Python,SQL,Анализ данных', 'FastAPI,PostgreSQL,Git,Docker', 'Сервис бронирования лабораторий', 'Спроектировала API расписания и добавила контроль пересечений занятий.', 'Разработчик Python', 'Лаборатория связи', 'Машинное обучение, автоматизация учебных сервисов'],
            [null, 'Корнеев Матвей Ильич', 'БИВ-41', 'Информатика и вычислительная техника', 'Java,SQL,Проектирование API', 'Spring,PostgreSQL,Git', 'Реестр оборудования', 'Реализовал поиск по инвентарному номеру и историю выдачи устройств.', 'Разработчик Java', 'Точка сборки', 'Распределённые системы'],
            [null, 'Сафина Ева Максимовна', 'БПИ-22', 'Прикладная информатика', 'TypeScript,Веб-разработка,JavaScript', 'Vue,Nuxt,Git,Figma', 'Афиша кампуса', 'Сверстала адаптивный календарь мероприятий и добавила фильтры по интересам.', 'Frontend-разработчик', 'Студия кампуса', 'Доступные интерфейсы'],
            [null, 'Серов Кирилл Антонович', 'БИТ-32', 'Информационная безопасность', 'Linux,Сетевые технологии,Python', 'Wireshark,Docker,Git', 'Мониторинг учебной сети', 'Настроил панель доступности учебных стендов и журнал технических работ.', 'Инженер сетей', 'Контур лабораторий', 'Сети связи'],
            [null, 'Соколова Дарья Игоревна', 'БПИ-41', 'Прикладная информатика', 'SQL,Анализ данных,Статистика', 'Power BI,Excel,PostgreSQL', 'Карта загрузки аудиторий', 'Подготовила отчёт об использовании аудиторий по дням недели.', 'Аналитик', 'Маяк данных', 'Визуализация данных'],
            [null, 'Исаев Тимур Романович', 'БИВ-21', 'Информатика и вычислительная техника', 'C++,Алгоритмы,Python', 'Git,CMake', 'Модель сети', 'Сравнил задержку передачи пакетов на разных топологиях.', 'Инженер', 'Линия связи', 'Алгоритмы маршрутизации'],
            ['pending', 'Тихонова Алиса Павловна', 'БПИ-31', 'Прикладная информатика', 'Python,SQL,Тестирование', 'Pytest,Git', 'Тесты сервиса записи', 'Проверила основные сценарии записи в лаборатории.', 'Инженер по тестированию', 'Точка сборки', 'Качество ПО'],
            ['revision', 'Фомин Артём Олегович', 'БИВ-22', 'Информатика и вычислительная техника', 'JavaScript,Веб-разработка', 'Vue,Git', 'Личный кабинет', 'Разработал форму входа.', 'Frontend-разработчик', 'Студия кампуса', 'Веб-приложения'],
            ['archive', 'Орехова Ирина Петровна', 'БПИ-42', 'Прикладная информатика', 'SQL,Python', 'Git,Excel', 'Отчёты практики', 'Подготовила сводные таблицы для кафедры.', 'Аналитик', 'Маяк данных', 'Статистика'],
        ];
        $profiles = [];
        foreach ($rows as $i => [$account,$name,$group,$program,$skills,$tools,$title,$text,$position,$company,$interests]) {
            $s = new Student(['name' => $name, 'study_group' => $group, 'course' => (int) substr($group, -2, 1), 'program' => $program, 'skills' => explode(',', $skills), 'tools' => explode(',', $tools), 'interests' => $interests, 'download_allowed' => $i % 2 === 0, 'job_status' => ['internship', 'active', 'open', 'active', 'open', 'closed'][$i] ?? 'internship']);
            $s->avatar = DemoMedia::avatar($i);
            $s->user_id = $account ? $users[$account]->id : null;
            $s->moderation_status = match ($account) {
                'pending' => 'pending','revision' => 'rejected',default => 'approved'
            };
            if ($account === 'revision') {
                $s->moderation_reason = 'Уточните свою роль в проекте и укажите, какие задачи решили самостоятельно.';
            }
            if ($account === 'archive') {
                $s->deleted_at = now();
            }
            $s->projects = [['title' => $title, 'description' => $text]];
            $s->jobs = $i === 5 ? [] : [['company' => $company, 'position' => $position, 'start' => '2025-06', 'end' => '2025-09']];
            $s->events = [['type' => $i % 2 ? 'contest' : 'hackathon', 'title' => $i % 2 ? 'Технологии кампуса' : 'Код связи', 'result' => $i % 2 ? 'Финал' : 'II место']];
            if (! $i) {
                $s->projects = [...$s->projects, ['title' => 'Статистика практик', 'description' => 'Собрала отчёт по направлениям практики и добавила экспорт в Excel.'], ['title' => 'Бот расписания', 'description' => 'Настроила напоминания о переносах занятий.'], ['title' => 'Карта кампуса', 'description' => 'Добавила поиск лабораторий по корпусу и этажу.']];
                $s->jobs = [...$s->jobs, ['position' => 'Стажёр-аналитик', 'company' => 'Маяк данных', 'start' => '2026-03', 'end' => null]];
                $s->events = [...$s->events, ['type' => 'contest', 'title' => 'Студенческий проект года', 'result' => 'Победитель'], ['type' => 'hackathon', 'title' => 'Связь будущего', 'result' => 'Финал'], ['type' => 'contest', 'title' => 'Данные в образовании', 'result' => 'III место']];
                $s->projects = [...$s->projects, ['title' => 'Мониторинг лабораторий', 'description' => 'Настроила сбор метрик доступности стендов и уведомления о сбоях.']];
            }
            $s->projects = array_map(fn ($project, $index) => $project + ['url' => "https://example.com/#project-$i-$index"], $s->projects, array_keys($s->projects));
            $s->hackathon = $i % 2 === 0;
            $s->contest = ! $i || $i % 2 === 1;
            $s->experience_months = $s->jobs ? Portfolio::months($s->jobs) : null;
            $s->portfolio_text = Portfolio::summary(array_merge($s->projects, $s->jobs, $s->events));
            $s->saveOrFail();
            if (! $i) {
                $doc = new Dompdf;
                $doc->setPaper('A4', 'landscape');
                $doc->loadHtml('<meta charset="UTF-8"><body style="font-family:DejaVu Sans;text-align:center;color:#392574"><div style="border:5px solid #392574;padding:55pt"><p>УЧЕБНЫЙ ОБРАЗЕЦ · ХАКАТОН «КОД СВЯЗИ»</p><h1 style="font-size:38pt">ДИПЛОМ</h1><h2>II место</h2><h2>Васильева Полина Андреевна</h2><p>Командная разработка сервиса бронирования лабораторий</p><p>Демонстрационные данные · 2026</p></div></body>', 'UTF-8');
                $doc->render();
                $uuid = (string) Str::uuid();
                $this->write($s->diplomaPath($uuid), $doc->output());
                $events = $s->events;
                $events[0]['diploma'] = $uuid;
                $events[0]['diploma_name'] = 'Диплом.pdf';
                $s->events = $events;
            }
            $s->resume = 'resumes/'.Str::uuid().'.pdf';
            $s->resume_name = 'Резюме_'.explode(' ', $name)[0].'.pdf';
            $this->write($s->resume, app(GenerateResume::class)->handle($s));
            $s->saveOrFail();
            $profiles[] = $s;
        }

        return $profiles;
    }

    private function jobs(array $users, array $profiles): void
    {
        $jobs = [
            ['Стажёр Python', 'Лаборатория связи', 'Python,SQL,Git,FastAPI', 'Стажировка в команде учебных сервисов. Предстоит разрабатывать API расписания и писать тесты вместе с наставником.', 'от 45 000 ₽ в месяц'],
            ['Аналитик данных', 'Маяк данных', 'SQL,Python,Power BI', 'Готовьте отчёты о доступности оборудования. Понадобятся SQL и базовая статистика.', '65 000 – 85 000 ₽'],
            ['Frontend-разработчик', 'Студия кампуса', 'Vue,TypeScript,Git', 'Помогите команде разработать личный кабинет студента и библиотеку компонентов.', 'от 70 000 ₽'],
            ['Инженер по тестированию', 'Точка сборки', 'Python,Pytest,Git', 'Проверяйте работу API и автоматизируйте регрессионные тесты.', 'от 55 000 ₽'],
            ['Инженер сетей', 'Контур лабораторий', 'Linux,Сетевые технологии,Docker', 'Настраивайте учебные стенды и системы мониторинга сети.', 'от 80 000 ₽'],
            ['Стажёр в команду платформы', 'Линия связи', 'Python,PostgreSQL,Docker', 'Участвуйте в развитии платформы для практических занятий.', 'от 50 000 ₽'],
            ['Инженер данных', 'Маяк данных', 'SQL,PostgreSQL', 'Готовьте витрины данных для отчётности.', null],
            ['Системный аналитик', 'Лаборатория связи', 'SQL,Проектирование API', 'Собирайте требования к сервисам кампуса.', null],
        ];
        foreach ($jobs as $i => [$title,$company,$skill_names,$description,$salary]) {
            $job = new Vacancy(compact('title', 'company', 'skill_names', 'description', 'salary') + ['city' => 'Ростов-на-Дону', 'kind' => ['internship', 'full', 'part'][$i % 3], 'format' => ['hybrid', 'remote', 'office'][$i % 3], 'visible_to_students' => $i !== 6]);
            $job->logo = DemoMedia::logo($company);
            $job->published_at = $i === 7 ? null : now()->subDays($i + 7);
            $job->saveOrFail();
            if ($i >= 5) {
                continue;
            }
            $status = ['reviewing', 'invited', 'rejected', 'submitted', 'accepted'][$i];
            $reason = $status === 'rejected' ? 'Для этой позиции нужен опыт разработки на Vue и TypeScript. Добавьте пример интерфейса в портфолио.' : null;
            $item = new VacancyApplication(['user_id' => $users['student']->id, 'student_id' => $profiles[0]->id, 'job_title' => $title, 'company' => $company, 'message' => ['Работаю с Python и FastAPI. В профиле есть сервис бронирования лабораторий.', 'Готова показать отчёт по данным практик.', null, 'Хочу развивать навыки тестирования API.', null][$i]]);
            $item->vacancy_id = $job->id;
            $item->status = $status;
            $item->rejection_reason = $reason;
            $item->created_at = now()->subDays($i + 2);
            $item->updated_at = $status === 'submitted' ? $item->created_at : now()->subHours($i + 1);
            $item->saveOrFail();
            if ($status !== 'submitted') {
                $this->notice($users['student'], 'application_status', 'Отклик · '.VacancyApplication::STATUSES[$status], $title.' · '.$company.($reason ? ' · '.$reason : ''), "/applications?application=$item->id");
            } else {
                $this->notice($users['career'], 'application', 'Новый отклик на вакансию', $title, "/vacancies/$job->id/applications");
            }
        }
        $this->notice($users['career'], 'moderation', 'Новая анкета на модерации', 'Анкета ждёт проверки.', "/moderation/{$profiles[6]->id}");
    }

    private function notice(User $user, string $kind, string $title, string $body, string $path): void
    {
        Notification::create(['user_id' => $user->id] + compact('kind', 'title', 'body', 'path'));
    }

    private function lists(array $users, array $profiles): void
    {
        foreach ([['career', 'Лаборатория связи', 'Стажёр Python', [0, 1, 3]], ['mentor', 'Маяк данных', 'Аналитик данных', [0, 4]]] as [$key,$company,$title,$ids]) {
            $list = new Shortlist(compact('company', 'title'));
            $list->user_id = $users[$key]->id;
            $list->saveOrFail();
            foreach ($ids as $i) {
                DB::table('shortlist_student')->insert(['shortlist_id' => $list->id, 'student_id' => $profiles[$i]->id]);
            }
            $recipient = $users[$key === 'career' ? 'mentor' : 'career'];
            $share = ShortlistShare::create(['sender_id' => $list->user_id, 'recipient_id' => $recipient->id, 'shortlist_id' => $list->id]);
            $this->notice($recipient, 'shortlist', 'Вам отправили подборку', $title.' · '.$company, "/shared/$share->id");
        }
    }

    private function history(array $users, Student $student): void
    {
        $rows = [];
        for ($day = 89; $day >= 1; $day--) {
            foreach (['career', 'mentor'] as $k => $key) {
                $at = now('Europe/Moscow')->subDays($day)->setTime(10 + 3 * $k, 15);
                $added = ($day === 3 && ! $k) || ($day === 7 && $k);
                if (! $added && crc32("showcase:$day:$k") % 11 > ($day < 30 ? 7 : 4)) {
                    continue;
                }
                $actor = $users[$key]->id;
                $kinds = ['profile'];
                if (($day + $k) % 3 !== 0) {
                    $kinds[] = 'resume';
                    if ($day % 4 === 0) {
                        $kinds[] = 'download';
                    }
                }
                if ($added) {
                    $kinds[] = 'shortlist';
                }
                foreach ($kinds as $n => $kind) {
                    $rows[] = ['student_id' => $student->id, 'owner_id' => $student->user_id, 'actor_id' => $actor, 'kind' => $kind, 'day' => $at->toDateString(), 'source_id' => $kind === 'shortlist' ? Shortlist::where('user_id', $actor)->value('id') : $actor, 'created_at' => $at->copy()->addMinutes($n)->utc()];
                }
            }
        }
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('student_activities')->insert($chunk);
        }
    }
}
