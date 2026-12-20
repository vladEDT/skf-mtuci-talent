<?php

namespace Database\Seeders;

final class DemoMedia
{
    public static function avatar(int $index): string
    {
        $portrait = [1, 2, 3, 2, 1, 2, 3, 2, 1][$index];

        return 'data:image/jpeg;base64,'.base64_encode(file_get_contents(__DIR__."/avatars/$portrait.jpg"));
    }

    public static function logo(string $company): ?string
    {
        $file = match ($company) {
            'Лаборатория связи' => 'signal','Маяк данных' => 'beacon','Студия кампуса' => 'studio','Точка сборки' => 'assembly','Контур лабораторий' => 'network','Линия связи' => 'line',default => null,
        };

        return $file ? 'data:image/png;base64,'.base64_encode(file_get_contents(__DIR__."/logos/$file.png")) : null;
    }
}
