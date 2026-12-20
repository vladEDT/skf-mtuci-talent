<?php

namespace App\Modules\Student\Actions;

use App\Modules\Auth\Models\User;
use App\Modules\Notification\Actions\Notify;
use App\Modules\Student\Models\ModerationSetting;
use App\Modules\Student\Models\Student;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

use function Illuminate\Support\defer;

final class NotifyModerationQueue
{
    public function handle(Student $student): void
    {
        if ($student->trashed()) {
            return;
        }

        $id = $student->id;
        if (ModerationSetting::enabled()) {
            foreach (User::where('role', 'staff')->where('can_moderate', true)->pluck('id') as $recipientId) {
                app(Notify::class)->handle($recipientId, 'moderation', 'Новая анкета на модерации', "Анкета №$id ждёт проверки.", "/moderation/$id");
            }
        }
        DB::afterCommit(fn () => defer(fn () => $this->send($id)));
    }

    private function send(int $id): void
    {
        if (! ModerationSetting::enabled() || ! Student::whereKey($id)->where('moderation_status', 'pending')->exists()) {
            return;
        }

        $title = 'Новая анкета на модерации';
        $url = rtrim(config('talent.frontend_url'), '/').'/moderation/'.$id;
        foreach (User::where('role', 'staff')->where('can_moderate', true)->select(['id', 'email'])->lazyById() as $recipient) {
            if ($recipient->hasShowcaseAddress()) {
                continue;
            }
            try {
                Mail::send(['html' => 'mail.review', 'text' => 'mail.review-text'],
                    compact('title', 'url', 'id'),
                    fn (Message $message) => $message->to($recipient->email)->subject('Талант СКФ МТУСИ — '.$title.' №'.$id));
            } catch (Throwable $exception) {
                Log::error('Не удалось уведомить сотрудника о новой анкете', ['student_id' => $id, 'staff_id' => $recipient->id, 'error' => $exception::class]);
            }
        }
    }
}
