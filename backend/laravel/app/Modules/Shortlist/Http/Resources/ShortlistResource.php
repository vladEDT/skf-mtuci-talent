<?php

namespace App\Modules\Shortlist\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ShortlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'company' => $this->company, 'title' => $this->title, 'updated_at' => $this->updated_at, 'students' => $this->students->map(fn ($student) => $student->only(['id', 'name', 'study_group', 'course', 'program', 'skills']))];
    }
}
