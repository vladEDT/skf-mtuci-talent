<?php

namespace App\Console\Commands;

use Database\Seeders\ShowcaseSeeder;
use Illuminate\Console\Command;

final class Showcase extends Command
{
    protected $signature = 'talent:demo {--full : Все анкеты и администратор для пустого стенда} {--reuse-student : Привязать анкету к пустому локальному student@showcase.test} {--check : Только проверить состояние набора}';

    protected $description = 'Установить вымышленный набор для защиты без изменения существующих анкет';

    public function handle(ShowcaseSeeder $demo): int
    {
        $full = $this->option('full');
        if ($full && ($this->option('reuse-student') || ! $demo->emptyStand())) {
            $this->error('Полный набор устанавливается только на пустой стенд без пользователей, анкет, вакансий и администраторов.');

            return self::FAILURE;
        }
        $count = $demo->existing();
        $reuse = $this->option('reuse-student');
        if ($reuse && ! $demo->canReuseStudent()) {
            $this->error('Нужен локальный стенд с Mailpit и только один занятый адрес student@showcase.test без анкеты и пароля.');

            return self::FAILURE;
        }
        if ($count && ! $reuse) {
            if ($demo->canReuseStudent()) {
                $this->info('Пустой локальный аккаунт можно сохранить. Запустите php artisan talent:demo --reuse-student');
            }
            $this->warn("Занято адресов из набора: $count. Существующие записи не изменены.");

            return $count === count(ShowcaseSeeder::ACCOUNTS) ? self::SUCCESS : self::FAILURE;
        }
        $this->info($reuse ? 'Существующий student@showcase.test получит анкету Полины и пароль студента. Будут добавлены остальные демоданные.' : 'Адреса свободны. Будут созданы учебные анкеты, вакансии, подборки и два сотрудника с доступом к каталогу.');
        if ($full) {
            $this->warn('Будут добавлены восемь анкет каталога и администратор с полными правами. Только для демонстрационного стенда.');
        }
        if ($this->option('check')) {
            return self::SUCCESS;
        }
        if (! $this->input->isInteractive() || ! $this->confirm('Добавить демоданные и пользователей в текущую базу?')) {
            return self::FAILURE;
        }
        $staff = $this->secret('Пароль для двух демосотрудников (от 14 символов, до 72 байт)');
        $student = $this->secret('Другой пароль для демостудентов (от 14 символов, до 72 байт)');
        $admin = $full ? $this->secret('Отдельный пароль администратора (от 14 символов, до 72 байт)') : null;
        if ($full && (! $demo->valid($admin) || in_array($admin, [$staff, $student], true))) {
            $this->error('Для администратора нужен отдельный пароль. Ничего не добавлено.');

            return self::FAILURE;
        }
        if ($staff === $student || ! $demo->valid($staff) || ! $demo->valid($student)) {
            $this->error('Нужны два разных пароля без пробелов по краям. Ничего не добавлено.');

            return self::FAILURE;
        }
        $demo->install($staff, $student, $reuse, $admin);
        $this->info('Набор установлен. Выберите вход по паролю.');
        if ($full) {
            $this->line(ShowcaseSeeder::ADMIN.' — администратор, вход через /admin/login');
        }
        foreach (ShowcaseSeeder::ACCOUNTS as $key => $name) {
            $this->line("$key@showcase.test — $name");
        }

        return self::SUCCESS;
    }
}
