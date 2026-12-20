<?php

namespace App\MoonShine\Pages;

use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Student\Models\DirectoryEntry;
use App\Modules\Student\Models\Student;
use App\Modules\Vacancy\Models\Vacancy;
use App\Modules\Vacancy\Models\VacancyApplication;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Components\Layout\Column;
use MoonShine\UI\Components\Layout\Grid;

final class Dashboard extends \MoonShine\Laravel\Pages\Dashboard
{
    public function getTitle(): string
    {
        return 'Талант СКФ МТУСИ';
    }

    protected function components(): iterable
    {
        return [
            Grid::make([
                $this->section('Студенты', [
                    'В каталоге' => Student::approved()->count(),
                    'На модерации' => Student::where('moderation_status', 'pending')->count(),
                    'В архиве' => Student::onlyTrashed()->count(),
                ]),
                $this->section('Центр карьеры', [
                    'Опубликовано вакансий' => Vacancy::whereNotNull('published_at')->count(),
                    'Отклики' => VacancyApplication::count(),
                    'Подборки' => Shortlist::count(),
                ]),
                $this->section('Справочники', [
                    'Записи справочников' => DirectoryEntry::count(),
                ]),
            ]),
        ];
    }

    private function section(string $title, array $counts): Column
    {
        $rows = [];
        foreach ($counts as $label => $count) {
            $rows[] = Heading::make($label.' · '.$count);
        }

        return Column::make([Box::make($title, $rows)], 4);
    }
}
