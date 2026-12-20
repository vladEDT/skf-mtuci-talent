<?php

namespace App\Modules\Student\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Student\Models\Student;
use App\Support\Avatar;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class SaveStudent
{
    public function handle(Student $student, array $data, User $actor): Student
    {
        $student->user_id = $actor->id;
        unset($data['owner_email']);
        $file = $data['resume'] ?? null;
        if (isset($data['avatar'])) {
            $student->avatar = Avatar::thumbnail($data['avatar']);
        }
        $uploads = $data['diplomas'] ?? [];
        unset($data['resume'],$data['avatar'],$data['diplomas']);
        $student->fill($data + ['tools' => []]);
        $stored = [];
        try {
            DB::transaction(function () use ($student, $file, $uploads, &$stored) {
                if ($student->exists) {
                    $current = Student::lockForUpdate()->findOrFail($student->id);
                    abort_if($current->revision !== $student->revision || $current->user_id !== $student->user_id, 409, 'Профиль изменился. Обновите страницу.');
                }
                $student->moderation_status = ModerationSetting::enabled() ? 'pending' : 'approved';
                $student->moderation_reason = null;
                if ($file) {
                    $student->resume_name = mb_substr($file->getClientOriginalName(), 0, 255);
                    $student->resume = $file->store('resumes', 'local') ?: throw new \RuntimeException('Upload failed');
                    $stored[] = $student->resume;
                }
                if ($uploads && ! $student->exists) {
                    $student->saveOrFail();
                }
                if ($uploads) {
                    $events = $student->events;
                    foreach ($uploads as $i => $upload) {
                        $uuid = (string) Str::uuid();
                        $path = $student->diplomaPath($uuid);
                        $stored[] = $upload->storeAs(dirname($path), basename($path), 'local') ?: throw new \RuntimeException('Upload failed');
                        $events[$i]['diploma'] = $uuid;
                        $events[$i]['diploma_name'] = mb_substr($upload->getClientOriginalName(), 0, 255);
                    }
                    $student->events = $events;
                }
                $student->saveOrFail();
            });
        } catch (Throwable $e) {
            if ($stored) {
                Storage::disk('local')->delete($stored);
            }
            throw $e;
        }

        return $student;
    }
}
