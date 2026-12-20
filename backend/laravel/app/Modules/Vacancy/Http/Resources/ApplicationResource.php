<?php

namespace App\Modules\Vacancy\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'status' => $this->status, 'rejection_reason' => $this->rejection_reason, 'revision' => $this->revision, 'created_at' => $this->created_at, 'message' => $this->message, 'student' => $this->student->only(['id', 'name', 'avatar', 'study_group', 'course', 'program', 'skills'])];
    }
}
