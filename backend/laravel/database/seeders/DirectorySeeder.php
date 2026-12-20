<?php

namespace Database\Seeders;

use App\Modules\Student\Models\DirectoryEntry;
use App\Modules\Student\Models\Student;
use Illuminate\Database\Seeder;

final class DirectorySeeder extends Seeder
{
    public function run(bool $backfill = true): void
    {
        $types = ['program' => ['Информатика и вычислительная техника', 'Программная инженерия', 'Инфокоммуникационные технологии и системы связи', 'Информационные системы и технологии', 'Прикладная математика и информатика'], 'skills' => ['PHP', 'Kotlin', 'JavaScript', 'C#', 'Swift', 'Rust', 'Go', 'Машинное обучение', 'Тестирование'], 'tools' => ['Laravel', 'React', 'PyTorch', 'Excel', 'Kubernetes'], 'interests' => ['Веб-разработка', 'Аналитика данных', 'Дизайн', 'Нейронные сети'], 'study_group' => []];
        foreach (json_decode(file_get_contents(__DIR__.'/demo.json'), true) as $i => $row) {
            $types['program'][] = $row[3];
            $types['study_group'][] = $row[1];
            foreach (['skills' => 4, 'tools' => 5, 'interests' => 6] as $kind => $pos) {
                $types[$kind] = array_merge($types[$kind], explode(',', $row[$pos]));
            }
            if ($backfill) {
                Student::where('resume', "resumes/demo-$i.pdf")->whereNull('experience_months')->update(['experience_months' => [12, 18, 8, 6, 24, 10, 2, 14][$i], 'hackathon' => in_array($i, [0, 3, 6]), 'contest' => in_array($i, [0, 1, 2, 4, 5, 6, 7])]);
            }
        }
        foreach ($types as $kind => $items) {
            foreach (array_unique($items) as $label) {
                DirectoryEntry::firstOrCreate(compact('kind', 'label'));
            }
        }
    }
}
