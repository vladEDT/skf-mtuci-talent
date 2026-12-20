<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\DB;

final class StudentDashboard
{
    public function handle(Student $student, int $days): array
    {
        $today = now(RecordActivity::TIMEZONE)->toImmutable()->startOfDay();
        $start = $today->subDays($days - 1);
        $previous = $start->subDays($days);
        $query = DB::table('student_activities')->where('student_id', $student->id)
            ->where('owner_id', $student->user_id)->whereBetween('day', [$previous->toDateString(), $today->toDateString()]);
        $rows = (clone $query)->selectRaw('day, kind, count(*) as amount')->groupBy('day', 'kind')->get();
        $empty = ['profile' => 0, 'resume' => 0, 'download' => 0, 'shortlist' => 0];
        $totals = $prior = $empty;
        $series = [];
        for ($date = $start; $date <= $today; $date = $date->addDay()) {
            $day = $date->toDateString();
            $series[$day] = ['date' => $day] + $empty;
        }
        foreach ($rows as $row) {
            if (isset($series[$row->day])) {
                $series[$row->day][$row->kind] = (int) $row->amount;
                $totals[$row->kind] += (int) $row->amount;
            } else {
                $prior[$row->kind] += (int) $row->amount;
            }
        }
        $query->where('day', '>=', $start->toDateString());
        $visitors = (clone $query)->where('kind', 'profile')->distinct()->count('actor_id');
        $recent = $query->orderByDesc('id')->limit(5)->get(['kind', 'day']);

        return [
            'days' => $days, 'series' => array_values($series), 'totals' => $totals, 'previous' => $prior,
            'visitors' => $visitors, 'recent' => $recent, 'completion' => $this->completion($student),
            'job_status' => $student->job_status, 'moderation_status' => $student->moderation_status,
            'moderation_reason' => $student->moderation_reason,
        ];
    }

    private function completion(Student $s): array
    {
        $projects = count($s->projects ?? []);
        $items = [
            ['Основные сведения', 20, filled($s->name) && filled($s->program) && filled($s->study_group) && $s->course],
            ['Фотография', 5, filled($s->avatar)],
            ['Резюме', 20, filled($s->resume)],
            ['Навыки', 20, filled($s->skills)],
            ['Проекты', 15, $projects > 0 || filled($s->experience)],
            ['Опыт или второй проект', 10, filled($s->jobs) || $s->experience_months > 0 || $projects >= 2],
            ['Достижения', 10, filled($s->events) || filled($s->achievements) || $s->hackathon || $s->contest],
        ];
        $score = 0;
        $missing = [];
        foreach ($items as [$label,$weight,$done]) {
            if ($done) {
                $score += $weight;
            } else {
                $missing[] = ['title' => $label, 'weight' => $weight];
            }
        }

        return compact('score', 'missing');
    }
}
