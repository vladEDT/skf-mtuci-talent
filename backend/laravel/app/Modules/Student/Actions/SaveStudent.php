<?php

namespace App\Modules\Student\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Student\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

final class SaveStudent
{
    public function handle(Student $student, array $data, User $actor): Student
    {
        $student->user_id = $actor->id;
        unset($data['owner_email']);
        $file = $data['resume'] ?? null;
        if (isset($data['avatar'])) {
            $source = @imagecreatefromstring($data['avatar']->get());
            if (! $source) {
                throw ValidationException::withMessages(['avatar' => 'Не удалось прочитать фото.']);
            }
            $size = min(imagesx($source), imagesy($source));
            $thumb = imagecreatetruecolor(192, 192);
            imagefill($thumb, 0, 0, 0xFFFFFF);
            imagecopyresampled($thumb, $source, 0, 0, intdiv(imagesx($source) - $size, 2), intdiv(imagesy($source) - $size, 2), 192, 192, $size, $size);
            ob_start();
            imagejpeg($thumb, null, 85);
            $student->avatar = 'data:image/jpeg;base64,'.base64_encode(ob_get_clean());
        }
        $uploads = $data['diplomas'] ?? [];
        unset($data['resume'],$data['avatar'],$data['diplomas']);
        $student->fill($data + ['tools' => []]);
        $stored = [];
        try {
            DB::transaction(function () use ($student, $file, $uploads, &$stored) {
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
