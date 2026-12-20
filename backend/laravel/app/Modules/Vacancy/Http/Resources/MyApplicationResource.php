<?php

namespace App\Modules\Vacancy\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MyApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only(['id', 'job_title', 'company', 'message', 'created_at', 'updated_at', 'status', 'rejection_reason']) + ['logo' => $this->vacancy?->company === $this->company ? $this->vacancy->logo : null];
    }
}
