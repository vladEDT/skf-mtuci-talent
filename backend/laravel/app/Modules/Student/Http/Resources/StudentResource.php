<?php

namespace App\Modules\Student\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only(['projects', 'jobs', 'events', 'avatar', 'resume_name', 'id', 'name', 'study_group', 'course', 'program', 'skills', 'tools', 'interests', 'experience', 'achievements', 'experience_months', 'contest', 'hackathon', 'download_allowed']) + [
            'owner_email' => $this->owner?->email,
            'archived' => $this->trashed(),
            'resume_url' => ! $this->trashed() && $this->resume ? "/api/v1/students/{$this->id}/resume" : null,
        ];
    }
}
