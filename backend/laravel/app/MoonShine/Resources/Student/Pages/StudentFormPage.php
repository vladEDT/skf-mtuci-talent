<?php

namespace App\MoonShine\Resources\Student\Pages;

use App\Modules\Auth\Models\User;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\File;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

final class StudentFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Text::make('ФИО', 'name')->required(),
            Select::make('Владелец анкеты', 'user_id')->options(User::where('role', 'student')->pluck('email', 'id')->all())->nullable()->searchable(),
            Text::make('Группа', 'study_group')->required(),
            Number::make('Курс', 'course')->min(1)->max(6)->required(),
            Text::make('Специальность', 'program')->required(),
            Text::make('Навыки через запятую', 'skill_names')->required(),
            Text::make('Инструменты через запятую', 'tool_names'),
            Text::make('Интересы', 'interests'),
            Number::make('Опыт в месяцах', 'experience_months')->min(0)->max(600)->nullable(),
            Textarea::make('Проекты и опыт', 'experience'),
            Textarea::make('Достижения', 'achievements'),
            Checkbox::make('Участие в хакатонах', 'hackathon'),
            Checkbox::make('Участие в конкурсах', 'contest'),
            File::make('Заменить резюме · PDF до 5 МБ', 'upload_pdf')->disk('local')->dir('resumes')->allowedExtensions(['pdf']),
            Checkbox::make('В архиве', 'in_archive'),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'name' => 'required|string|max:180',
            'user_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'student'), Rule::unique('students', 'user_id')->ignore($item->getKey())],
            'course' => 'required|integer|between:1,6',
            'study_group' => 'required|string|max:40',
            'program' => 'required|string|max:200',
            'experience_months' => 'nullable|integer|between:0,600',
            'skill_names' => 'required|string|max:1000',
            'tool_names' => 'nullable|string|max:1000',
            'upload_pdf' => [$item->getOriginal()->resume ? 'nullable' : 'required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
        ];
    }
}
