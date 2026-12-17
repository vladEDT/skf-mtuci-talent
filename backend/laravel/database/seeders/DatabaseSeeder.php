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
        foreach (json_decode(file_get_contents(__DIR__.'/demo.json'), true, flags: JSON_THROW_ON_ERROR) as $i => $row) {
            [$name,$group,$course,$program,$skills,$tools,$interests,$experience,$achievements,$allowed] = $row;
            $student = new Student(compact('name', 'course', 'program', 'interests', 'experience', 'achievements') + ['study_group' => $group, 'skills' => explode(',', $skills), 'tools' => explode(',', $tools), 'download_allowed' => $allowed]);
            $student->resume = "resumes/demo-$i.pdf";
            Storage::disk('local')->put($student->resume, file_get_contents(__DIR__."/pdf/$i.pdf"));
            $student->save();
        }
        $this->call([DemoUsersSeeder::class, DirectorySeeder::class]);
    }
}
