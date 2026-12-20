<?php

use App\Modules\Auth\Providers\AuthModuleServiceProvider;
use App\Modules\Notification\Providers\NotificationModuleServiceProvider;
use App\Modules\Shortlist\Providers\ShortlistModuleServiceProvider;
use App\Modules\Student\Providers\StudentModuleServiceProvider;
use App\Modules\Vacancy\Providers\VacancyModuleServiceProvider;
use App\Providers\MoonShineServiceProvider;

return [
    VacancyModuleServiceProvider::class,
    NotificationModuleServiceProvider::class,
    MoonShineServiceProvider::class,
    ShortlistModuleServiceProvider::class,
    AuthModuleServiceProvider::class,
    StudentModuleServiceProvider::class,
];
