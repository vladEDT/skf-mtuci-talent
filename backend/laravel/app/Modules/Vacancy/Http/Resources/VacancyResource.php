<?php

namespace App\Modules\Vacancy\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class VacancyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only(['id', 'logo', 'title', 'company', 'salary', 'city', 'description', 'format', 'kind', 'url', 'visible_to_students', 'published_at']) + ['required_skills' => $this->required_skills ?? [], 'match' => $this->whenHas('match'), 'applications_count' => $this->whenCounted('applications'), 'applied' => $this->whenHas('applied')];
    }
}
