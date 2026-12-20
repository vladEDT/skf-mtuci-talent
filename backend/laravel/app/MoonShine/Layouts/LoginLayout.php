<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use MoonShine\Crud\Traits\WithComponentsPusher;
use MoonShine\Laravel\Layouts\BaseLayout;
use MoonShine\UI\Components\Components;
use MoonShine\UI\Components\FlexibleRender;
use MoonShine\UI\Components\Heading;
use MoonShine\UI\Components\Layout\Body;
use MoonShine\UI\Components\Layout\Div;
use MoonShine\UI\Components\Layout\Html;
use MoonShine\UI\Components\Layout\Layout;

final class LoginLayout extends BaseLayout
{
    use WithComponentsPusher;
    use WithTalentBrand;

    public function getTitle(): string
    {
        return 'Вход в панель управления';
    }

    public function getDescription(): string
    {
        return 'Используйте учётную запись администратора СКФ МТУСИ.';
    }

    public function build(): Layout
    {
        return Layout::make([
            Html::make([
                $this->getHeadComponent(),
                Body::make([
                    Div::make([
                        Div::make([
                            $this->getLogoComponent(),
                        ])->class('authentication-logo'),

                        Div::make([
                            Div::make([
                                Heading::make(
                                    $this->getTitle(),
                                )->h(1, false),
                                Div::make([
                                    FlexibleRender::make(
                                        $this->getDescription(),
                                    ),
                                ])->class('description'),
                            ])->class('authentication-header'),

                            Components::make($this->getPage()->getComponents()),
                        ])->class('authentication-content'),

                        ...$this->getPushedComponents(),
                    ])->class('authentication'),
                ]),
            ])
                ->customAttributes([
                    'lang' => $this->getHeadLang(),
                ])
                ->withAlpineJs()
                ->when(
                    $this->hasThemes() || $this->isAlwaysDark(),
                    fn (Html $html): Html => $html->withThemes($this->isAlwaysDark())
                ),
        ]);
    }
}
