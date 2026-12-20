<?php

namespace App\MoonShine\Resources\User\Pages;

use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Email;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;

final class UserFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Email::make('Почта', 'email')->required(),
            Select::make('Роль', 'role')->options(['staff' => 'Сотрудник',
                'student' => 'Студент'])->required(),
            Switcher::make('Модерация анкет', 'can_moderate')->showWhen('role', '=', 'staff')->hint('Проверка анкет, решения и уведомления о новых заявках.'),
            Switcher::make('Управление вакансиями', 'can_manage_vacancies')->showWhen('role', '=', 'staff')->hint('Просмотр, создание, публикация и удаление вакансий центра карьеры.'),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'email' => ['required', 'email', 'max:254', Rule::unique('users', 'email')->ignore($item->getKey())],
            'can_moderate' => ['sometimes', 'boolean'], 'can_manage_vacancies' => ['sometimes', 'boolean'], 'role' => ['required', Rule::in($item->getOriginal()->exists && $item->getOriginal()->profile()->exists() ? ['student'] : ['student', 'staff'])],
        ];
    }
}
