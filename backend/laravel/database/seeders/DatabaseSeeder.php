<?php

namespace Database\Seeders;

use App\Modules\Student\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Student::withTrashed()->exists()) {
            return;
        }
        $this->profiles(function (string $path, string $contents) {
            Storage::disk('local')->put($path, $contents);
        });
        $this->call([DemoUsersSeeder::class, DirectorySeeder::class]);
    }

    public function profiles(callable $write): void
    {
        foreach (json_decode(file_get_contents(__DIR__.'/demo.json'), true, flags: JSON_THROW_ON_ERROR) as $i => $row) {
            [$name,$group,$course,$program,$skills,$tools,$interests,$experience,$achievements,$allowed] = $row;
            $student = new Student(compact('name', 'course', 'program', 'interests', 'experience', 'achievements') + ['study_group' => $group, 'skills' => explode(',', $skills), 'tools' => explode(',', $tools), 'download_allowed' => $allowed]);
            [$title, $description] = explode("\n", $experience, 2);
            $student->projects = [['title' => $title, 'description' => $i === 0 ? explode("\n", $description)[0] : $description, 'url' => "https://example.com/#campus-$i"]];
            $student->experience = null;
            if ($i === 0) {
                $student->jobs = [['company' => 'Учебная лаборатория', 'position' => 'Стажёр', 'start' => '2025-01', 'end' => '2025-12']];
                $student->events = [['type' => 'hackathon', 'title' => 'Код кампуса', 'result' => 'Финал'], ['type' => 'contest', 'title' => 'Студенческий стартап', 'result' => '2 место']];
                $student->achievements = 'Добавила тесты к API и подготовила SQL-запросы для отчётов.';
            }
            $student->avatar = DemoMedia::avatar($i);
            $student->resume = "resumes/demo-$i.pdf";
            $write($student->resume, file_get_contents(__DIR__."/pdf/$i.pdf"));
            $student->job_status = ['internship', 'active', 'open', 'closed'][$i % 4];
            $student->moderation_status = 'approved';
            $student->save();
        }
    }
}
