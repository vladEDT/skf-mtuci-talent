<?php

namespace App\MoonShine\Resources\Shortlist\Pages;

use App\Modules\Auth\Models\User;
use App\MoonShine\Resources\Student\StudentResource;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Fields\Relationships\BelongsToMany;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;

final class ShortlistFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Text::make('Компания', 'company')->required(),
            Text::make('Название', 'title')->required(),
            Select::make('Сотрудник', 'user_id')->options(User::where('role', 'staff')->pluck('email', 'id')->all())->searchable()->required(),
            BelongsToMany::make('Студенты', 'students', 'name', StudentResource::class)->valuesQuery(fn ($query) => $query->where('moderation_status', 'approved')->whereNull('deleted_at'))->selectMode()->searchable(),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'company' => 'required|string|max:120',
            'title' => 'required|string|max:120',
            'user_id' => ['required', Rule::exists('users', 'id')->where('role', 'staff')],
            'students' => 'sometimes|array',
            'students.*' => ['integer', Rule::exists('students', 'id')->whereNull('deleted_at')->where('moderation_status', 'approved')]];
    }
}
