<?php

namespace App\MoonShine\Resources\Vacancy\Pages;

use App\Modules\Vacancy\Actions\SaveVacancy;
use App\Modules\Vacancy\Http\Requests\VacancyRequest;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\File;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Switcher;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

final class VacancyFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Text::make('Название вакансии', 'title')->required(), Text::make('Компания', 'company')->required(), Text::make('Город', 'city')->nullable(),
            File::make('Логотип компании', 'logo_upload')->accept('image/jpeg,image/png,image/webp')->hint('JPG, PNG или WebP до 2 МБ')->onApply(fn ($job) => app(SaveVacancy::class)->applyLogo($job, request()->file('logo_upload'), request()->boolean('remove_logo'))),
            Switcher::make('Убрать логотип', 'remove_logo')->onApply(fn ($job) => $job),
            Select::make('Занятость', 'kind')->options(['internship' => 'Стажировка', 'full' => 'Полная занятость', 'part' => 'Частичная занятость'])->required(),
            Select::make('Формат работы', 'format')->options(['remote' => 'Удалённо', 'office' => 'В офисе', 'hybrid' => 'Гибрид'])->required(),
            Text::make('Оплата', 'salary')->nullable(), Textarea::make('Задачи, требования и условия', 'description')->required(),
            Text::make('Требуемые навыки', 'skill_names')->nullable()->hint('Через запятую, например Python, SQL, Git. Используются для подбора кандидатов и рекомендаций.'),
            Text::make('Сайт работодателя', 'url')->nullable(),
            Switcher::make('Опубликовать', 'published'),
            Switcher::make('Показывать студентам', 'visible_to_students')->hint('Действует для опубликованных вакансий, если в настройках включён раздел вакансий.'),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        $rules = VacancyRequest::fields();
        $rules['logo_upload'] = $rules['logo'];
        unset($rules['logo']);

        return $rules;
    }
}
