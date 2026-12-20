<?php

namespace App\Modules\Vacancy\Support;

use App\Modules\Student\Models\Student;

final class SkillMatch
{
    private static function index(array $tags): array
    {
        $result = [];
        foreach ($tags as $tag) {
            $name = trim(preg_replace('/\s+/u', ' ', $tag));
            if ($name !== '') {
                $result[mb_strtolower($name)] ??= $name;
            }
        }

        return $result;
    }

    public static function parse(?string $tags): array
    {
        return array_values(self::index(explode(',', $tags ?? '')));
    }

    public static function compare(array $required, Student $student): ?array
    {
        $needs = self::index($required);
        if (! $needs) {
            return null;
        }
        $has = self::index([...($student->skills ?? []), ...($student->tools ?? [])]);
        $matched = array_values(array_intersect_key($needs, $has));

        return ['percent' => (int) round(100 * count($matched) / count($needs)), 'matched' => $matched, 'missing' => array_values(array_diff_key($needs, $has))];
    }
}
