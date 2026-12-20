<?php

namespace App\Modules\Student\Support;

final class Portfolio
{
    public static function rules(): array
    {
        return [
            'projects' => 'sometimes|array|list',
            'projects.*' => 'array:title,url,description',
            'projects.*.title' => 'required|string|max:5000',
            'projects.*.url' => 'nullable|string|url:http,https|max:2048',
            'projects.*.description' => 'nullable|string|max:5000',
            'jobs' => 'sometimes|array|list',
            'jobs.*' => 'array:company,position,start,end',
            'jobs.*.company' => 'required|string|max:200',
            'jobs.*.position' => 'required|string|max:200',
            'jobs.*.start' => 'required|date_format:Y-m|after_or_equal:1900-01|before_or_equal:'.now()->format('Y-m'),
            'jobs.*.end' => 'nullable|date_format:Y-m|after_or_equal:jobs.*.start|before_or_equal:'.now()->format('Y-m'),
            'events' => 'sometimes|array|list',
            'events.*' => 'array:type,title,result,diploma,diploma_name',
            'events.*.diploma_name' => 'exclude',
            'events.*.diploma' => 'nullable|uuid|distinct',
            'events.*.type' => 'required|in:hackathon,contest',
            'events.*.title' => 'required|string|max:250',
            'events.*.result' => 'nullable|string|max:1000',
        ];
    }

    public static function months(array $jobs): int
    {
        $months = [];
        foreach ($jobs as $job) {
            $start = new \DateTimeImmutable($job['start'].'-01');
            $end = new \DateTimeImmutable((($job['end'] ?? null) ?: now()->format('Y-m')).'-01');
            for ($date = $start; $date <= $end; $date = $date->modify('+1 month')) {
                $months[$date->format('Y-m')] = true;
            }
        }

        return count($months);
    }

    public static function summary(array $rows): string
    {
        $lines = [];
        foreach ($rows as $row) {
            unset($row['diploma'], $row['diploma_name']);
            if (isset($row['type'])) {
                $row['type'] = $row['type'] === 'hackathon' ? 'Хакатон' : 'Конкурс';
            }
            if (isset($row['start']) && empty($row['end'])) {
                $row['end'] = 'по настоящее время';
            }
            $lines[] = implode(' · ', array_filter($row, fn ($v) => $v !== null && $v !== ''));
        }

        return implode("\n", $lines);
    }
}
