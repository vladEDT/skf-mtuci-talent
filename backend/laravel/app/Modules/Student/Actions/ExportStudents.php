<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use App\Modules\Student\Support\Portfolio;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class ExportStudents
{
    public function handle(Collection $students): void
    {
        $book = new Spreadsheet;
        $sheet = $book->getActiveSheet()->setTitle('Кандидаты');
        $sheet->fromArray(['ФИО', 'Группа', 'Курс', 'Направление', 'Навыки', 'Инструменты', 'Интересы', 'Опыт и проекты', 'Достижения', 'Стаж, мес.', 'Хакатоны', 'Конкурсы', 'Поиск работы']);
        foreach ([36, 15, 10, 32, 34, 32, 32, 56, 36, 16, 16, 16, 36] as $i => $width) {
            $sheet->getColumnDimensionByColumn($i + 1)->setWidth($width);
        }
        $sheet->getStyle('A1:M1')->applyFromArray(['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '38267C']]]);
        $sheet->getRowDimension(1)->setRowHeight(26);
        foreach ($students as $i => $s) {
            $row = $i + 2;
            $values = [$s->name, $s->study_group, $s->course, $s->program, implode(', ', $s->skills), implode(', ', $s->tools), $s->interests, trim(($s->experience ?? '')."\n".Portfolio::summary(array_merge($s->projects ?? [], $s->jobs ?? []))), trim(($s->achievements ?? '')."\n".Portfolio::summary($s->events ?? [])), $s->experience_months, $s->hackathon ? 'Да' : 'Нет', $s->contest ? 'Да' : 'Нет', Student::JOB_STATUSES[$s->job_status] ?? 'Не указан'];
            foreach ($values as $j => $value) {
                $sheet->setCellValueExplicit([$j + 1, $row], $value ?? '', $j === 2 || ($j === 9 && $value !== null) ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING);
            }
            if ($row % 2 === 0) {
                $sheet->getStyle("A$row:M$row")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F3F1FC');
            }
        }
        $end = $students->count() + 1;
        $sheet->getStyle("A1:M$end")->getAlignment()->setWrapText(true)->setVertical('center');
        $sheet->freezePane('B2')->setAutoFilter("A1:M$end");
        (new Xlsx($book))->save('php://output');
        $book->disconnectWorksheets();
    }
}
