<?php

declare(strict_types=1);

namespace App\MoonShine\Pages;

use App\MoonShine\Layouts\LoginLayout;
use MoonShine\Core\Attributes\Layout;
use MoonShine\MenuManager\Attributes\SkipMenu;

#[SkipMenu]
#[Layout(LoginLayout::class)]
final class LoginPage extends \MoonShine\Laravel\Pages\LoginPage {}
