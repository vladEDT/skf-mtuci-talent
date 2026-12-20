<?php

namespace App\MoonShine\Layouts;

use MoonShine\UI\Components\Layout\Logo;

trait WithTalentBrand
{
    protected function getLogoComponent(): Logo
    {
        return parent::getLogoComponent()->darkMode($this->getAssetManager()->getAsset('/mtuci-light.svg'));
    }
}
