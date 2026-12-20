<?php

namespace App\Modules\Vacancy\Actions;

use App\Modules\Notification\Actions\Notify;
use App\Modules\Vacancy\Models\VacancyApplication;
use Illuminate\Support\Facades\DB;

final class ChangeApplicationStatus
{
    public function __construct(private Notify $notify) {}

    public function handle(int $id, int $application, array $data): void
    {
        DB::transaction(function () use ($id, $application, $data) {
            $item = VacancyApplication::query()->where('vacancy_id', $id)->visible()->lockForUpdate()->findOrFail($application);
            abort_if($item->revision !== (int) $data['revision'], 409);
            $status = $data['status'];
            $reason = $status === 'rejected' ? trim($data['rejection_reason']) : null;
            if ($item->status === $status && $item->rejection_reason === $reason) {
                return;
            }
            $corrected = $item->status === $status;
            $item->status = $status;
            $item->rejection_reason = $reason;
            $item->revision++;
            $item->saveOrFail();
            $title = $corrected ? 'Уточнена причина отказа' : 'Отклик · '.VacancyApplication::STATUSES[$status];
            $body = "«{$item->job_title}» · {$item->company}";
            if ($reason !== null) {
                $body .= '. Причина отказа — '.$reason;
            }
            $this->notify->handle($item->user_id, 'application_status', $title, $body, "/applications?application={$item->id}");
        });
    }
}
