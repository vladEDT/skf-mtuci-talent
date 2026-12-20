<?php

namespace Database\Seeders;

use App\Modules\Vacancy\Models\Vacancy;
use Illuminate\Database\Seeder;

final class DemoVacanciesSeeder extends Seeder
{
    public function run(): void
    {
        if (Vacancy::exists()) {
            return;
        }
        foreach ([
            ['Стажёр Python', 'Лаборатория связи', 'Python, SQL, Git', 'Разработка API сервиса бронирования аудиторий и тестирование запросов.'],
            ['Аналитик данных', 'Маяк данных', 'SQL, Python, Power BI', 'Анализ обезличенных данных и подготовка отчётов.'],
            ['Веб-разработчик', 'Студия кампуса', 'Vue, TypeScript, Git', 'Разработка интерфейсов студенческого портала.'],
        ] as [$title,$company,$skill_names,$description]) {
            $job = new Vacancy(compact('title', 'company', 'skill_names', 'description') + ['format' => 'hybrid', 'kind' => 'internship', 'city' => 'Ростов-на-Дону']);
            $job->published_at = now();
            $job->save();
        }
    }
}
