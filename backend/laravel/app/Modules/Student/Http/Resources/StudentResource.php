<?php

namespace App\Modules\Student\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $prefix = $request->routeIs('moderation.show') ? '/api/v1/students/moderation' : '/api/v1/students';

        return $this->resource->only(['job_status', 'moderation_status', 'moderation_reason', 'revision', 'projects', 'jobs', 'events', 'avatar', 'resume_name', 'id', 'name', 'study_group', 'course', 'program', 'skills', 'tools', 'interests', 'experience', 'achievements', 'experience_months', 'contest', 'hackathon', 'download_allowed']) + [
            'owner_email' => $this->owner?->email,
            'archived' => $this->trashed(),
            'resume_url' => ! $this->trashed() && $this->resume ? "{$prefix}/{$this->id}/resume" : null,
        ];
    }
}
