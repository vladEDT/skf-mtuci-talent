<?php

namespace App\Modules\Student\Actions;

use App\Modules\Student\Models\Student;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

final class NotifyModerationResult
{
    public function handle(Student $student): void
    {
        if (! $student->user_id || $student->trashed() || $student->moderation_status === 'pending') {
            return;
        }

        $id = $student->id;
        $owner = $student->user_id;
        $status = $student->moderation_status;
        $reason = $student->moderation_reason;

        DB::afterCommit(static function () use ($id, $owner, $status, $reason) {
            try {
                $profile = Student::whereKey($id)->where('user_id', $owner)->where('moderation_status', $status)->first();
                $recipient = $profile?->owner;
                if (! $recipient || $recipient->isStaff() || $recipient->hasShowcaseAddress() || $profile->moderation_reason !== $reason) {
                    return;
                }

                $approved = $status === 'approved';
                $title = $approved ? 'Профиль подтверждён' : 'Профиль отклонён';
                $url = rtrim(config('talent.frontend_url'), '/').'/profile';

                Mail::send(['html' => 'mail.result', 'text' => 'mail.result-text'],
                    compact('approved', 'title', 'reason', 'url'),
                    fn (Message $message) => $message->to($recipient->email)->subject('Талант СКФ МТУСИ — '.$title));
            } catch (Throwable $exception) {
                // Решение уже сохранено. Не раскрываем адрес и текст письма в журнале.
                Log::error('Не удалось отправить результат модерации', ['student_id' => $id, 'error' => $exception::class]);
            }
        });
    }
}
