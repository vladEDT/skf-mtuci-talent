<?php

namespace App\MoonShine\Resources\Student\Pages;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use App\Modules\Student\Support\Portfolio;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\File;
use MoonShine\UI\Fields\Hidden;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Preview;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

final class StudentFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Select::make('Статус профиля', 'moderation_status')->options(Student::STATUSES)->required(),
            Textarea::make('Причина отклонения', 'moderation_reason')->hint('При отклонении укажите, что студенту нужно исправить.')->nullable(),
            Hidden::make('revision'),
            Preview::make('Документы', 'documents', fn (Student $student) => view('admin.student-documents', compact('student'))->render()),
            Text::make('ФИО', 'name')->required(),
            Select::make('Владелец анкеты', 'user_id')->options(User::where('role', 'student')->pluck('email', 'id')->all())->nullable()->searchable(),
            Text::make('Группа', 'study_group')->required(),
            Number::make('Курс', 'course')->min(1)->max(6)->required(),
            Select::make('Поиск работы', 'job_status')->options(Student::JOB_STATUSES)->nullable(),
            Text::make('Специальность', 'program')->required(),
            Text::make('Навыки через запятую', 'skill_names')->required(),
            Text::make('Инструменты через запятую', 'tool_names'),
            Text::make('Интересы', 'interests'),
            Number::make('Опыт в месяцах', 'experience_months')->min(0)->max(600)->nullable(),
            Textarea::make('Прежнее описание', 'experience'),
            Json::make('Проекты', 'projects')->fields([Text::make('Название', 'title'), Text::make('URL', 'url'), Textarea::make('Описание', 'description')])->creatable()->removable(),
            Json::make('Места работы', 'jobs')->fields([Text::make('Компания', 'company'), Text::make('Должность', 'position'), Text::make('С ГГГГ-ММ', 'start'), Text::make('По ГГГГ-ММ', 'end')])->creatable()->removable(),
            Json::make('Мероприятия', 'events')->fields([Select::make('Тип', 'type')->options(['contest' => 'Конкурс', 'hackathon' => 'Хакатон']), Text::make('Название', 'title'), Text::make('Результат', 'result'), Hidden::make('diploma')])->creatable()->removable(),
            Textarea::make('Достижения', 'achievements'),
            Checkbox::make('Участие в хакатонах', 'hackathon'),
            Checkbox::make('Участие в конкурсах', 'contest'),
            File::make('Заменить резюме · PDF до 5 МБ', 'upload_pdf')->disk('local')->dir('resumes')->allowedExtensions(['pdf']),
            Checkbox::make('В архиве', 'in_archive'),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return Portfolio::rules() + [
            'moderation_status' => ['required', Rule::in(array_keys(Student::STATUSES))],
            'moderation_reason' => 'nullable|required_if:moderation_status,rejected|string|max:500',
            'revision' => $item->getKey() ? ['required', 'integer', Rule::in([$item->getOriginal()->revision])] : ['nullable'],
            'name' => 'required|string|max:180',
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'student'), Rule::unique('students', 'user_id')->ignore($item->getKey())],
            'course' => 'required|integer|between:1,6',
            'study_group' => 'required|string|max:40',
            'job_status' => ['nullable', Rule::in(array_keys(Student::JOB_STATUSES))],
            'program' => 'required|string|max:200',
            'experience_months' => 'nullable|integer|between:0,600',
            'skill_names' => 'required|string|max:1000',
            'tool_names' => 'nullable|string|max:1000',
            'upload_pdf' => [$item->getOriginal()->resume ? 'nullable' : 'required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
        ];
    }
}
