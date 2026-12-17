<?php

use App\Modules\Auth\Providers\AuthModuleServiceProvider;
use App\Modules\Shortlist\Providers\ShortlistModuleServiceProvider;
use App\Modules\Student\Providers\StudentModuleServiceProvider;

return [
 App\Providers\MoonShineServiceProvider::class,
    ShortlistModuleServiceProvider::class,
    AuthModuleServiceProvider::class,
    StudentModuleServiceProvider::class,
];
