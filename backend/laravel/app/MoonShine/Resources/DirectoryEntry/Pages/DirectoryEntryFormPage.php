<?php

namespace App\MoonShine\Resources\DirectoryEntry\Pages;

use App\Modules\Student\Models\DirectoryEntry;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;

final class DirectoryEntryFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [Box::make([
            Select::make('Раздел', 'kind')->options(DirectoryEntry::TYPES)->required(),
            Text::make('Значение', 'label')->required(),
        ])];
    }

    protected function rules(DataWrapperContract $item): array
    {
        $kind = request('kind');
        $length = match ($kind) {
            'program' => 200,
            'study_group' => 40,
            default => 70,
        };
        $rules = ['required', 'string', "max:$length", Rule::unique('directory_entries', 'label')->where('kind', $kind)->ignore($item->getKey())];
        if (in_array($kind, ['skills', 'tools', 'interests'], true)) {
            $rules[] = 'not_regex:/[,;\r\n]/';
        }

        return [
            'kind' => ['required', Rule::in(array_keys(DirectoryEntry::TYPES))],
            'label' => $rules,
        ];
    }
}
