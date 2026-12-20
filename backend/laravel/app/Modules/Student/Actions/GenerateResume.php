<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Dompdf\Dompdf;
use Dompdf\Options;

final class GenerateResume
{
    public function handle(Student $student, ?string $contact = null): string
    {
        $options = new Options;
        $options->setIsRemoteEnabled(false);
        $options->setIsPhpEnabled(false);
        $options->setIsJavascriptEnabled(false);
        $options->setFontCache(storage_path('framework/cache'));
        $pdf = new Dompdf($options);
        $pdf->setPaper('A4');
        $pdf->loadHtml(view('resume', compact('student', 'contact'))->render(), 'UTF-8');
        $pdf->render();
        $font = $pdf->getFontMetrics()->getFont('DejaVu Sans', 'normal');
        $pdf->getCanvas()->page_text(40, 802, 'ТАЛАНТ  /  СКФ МТУСИ', $font, 8, [0.34, 0.3, 0.52]);
        $pdf->getCanvas()->page_text(520, 802, '{PAGE_NUM} / {PAGE_COUNT}', $font, 8, [0.34, 0.3, 0.52]);

        return $pdf->output();
    }
}
