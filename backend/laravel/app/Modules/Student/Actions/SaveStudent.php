<?php

namespace App\Modules\Student\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\Storage;
use Throwable;

final class SaveStudent
{
    public function handle(Student $student, array $data, User $actor): Student
    {
        $student->user_id = $actor->id;
        unset($data['owner_email']);
        $file = $data['resume'] ?? null;
        unset($data['resume']);
        $student->fill($data + ['tools' => []]);
        if ($file) {
            $student->resume = $file->store('resumes', 'local') ?: throw new \RuntimeException('Upload failed');
        }
        try {
            $student->saveOrFail();
        } catch (Throwable $e) {
            if ($file) {
                Storage::disk('local')->delete($student->resume);
            }
            throw $e;
        }

        return $student;
    }
}
