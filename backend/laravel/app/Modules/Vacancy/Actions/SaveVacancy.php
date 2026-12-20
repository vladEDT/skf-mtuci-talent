<?php

namespace App\Modules\Vacancy\Actions;

use App\Modules\Vacancy\Models\Vacancy;
use App\Support\Avatar;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

final class SaveVacancy
{
    public function applyLogo(Vacancy $vacancy, ?UploadedFile $file, bool $remove): Vacancy
    {
        if ($file) {
            $vacancy->logo = Avatar::thumbnail($file, logo: true);
        } elseif ($remove) {
            $vacancy->logo = null;
        }

        return $vacancy;
    }

    public function handle(Vacancy $vacancy, array $values): void
    {
        $vacancy->fill(Arr::except($values, ['published', 'logo', 'remove_logo']));
        $this->applyLogo($vacancy, $values['logo'] ?? null, (bool) ($values['remove_logo'] ?? false));
        $vacancy->published = $values['published'];
        $vacancy->saveOrFail();
    }
}
