<?php

namespace App\MoonShine\Pages;

use App\Modules\Shortlist\Models\Shortlist;
use App\Modules\Student\Models\DirectoryEntry;
use App\Modules\Student\Models\Student;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Layout\Box;

final class Dashboard extends \MoonShine\Laravel\Pages\Dashboard
{
    public function getTitle(): string
    {
        return 'Кадровый контур · СКФ МТУСИ';
    }

    protected function components(): iterable
    {
        return [Box::make('Каталог', [Heading::make('Активные анкеты · '.Student::count()), Heading::make('В архиве · '.Student::onlyTrashed()->count())]), Box::make('Данные', [Heading::make('Подборки · '.Shortlist::count()), Heading::make('Записи справочников · '.DirectoryEntry::count())])];
    }
}
