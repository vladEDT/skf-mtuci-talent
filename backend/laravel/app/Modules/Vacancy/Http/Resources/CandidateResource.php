<?php

namespace App\Modules\Vacancy\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class CandidateResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only(['id', 'name', 'study_group', 'program', 'course', 'avatar', 'job_status', 'match']);
    }
}
