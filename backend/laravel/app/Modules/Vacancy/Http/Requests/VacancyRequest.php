<?php

namespace App\Modules\Vacancy\Http\Requests;

use App\Modules\Vacancy\Support\SkillMatch;
use Illuminate\Foundation\Http\FormRequest;

final class VacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->managesVacancies();
    }

    public function rules(): array
    {
        return self::fields();
    }

    public static function fields(): array
    {
        return [
            'logo' => 'bail|nullable|file|max:2048|image|mimes:jpg,jpeg,png,webp|dimensions:max_width=4096,max_height=4096',
            'remove_logo' => 'sometimes|boolean',
            'title' => 'required|string|max:140', 'company' => 'required|string|max:120', 'city' => 'nullable|string|max:100',
            'format' => 'required|in:remote,office,hybrid', 'kind' => 'required|in:internship,full,part',
            'salary' => 'nullable|string|max:80', 'description' => 'required|string|max:5000',
            'url' => ['nullable', 'string', 'max:1000', 'url:https,http', 'regex:~^https?://(?![^/?#]*@)~i'],
            'skill_names' => ['bail', 'nullable', 'string', 'max:3000', function ($attribute, $value, $fail) {
                $tags = SkillMatch::parse($value);
                if (count($tags) > 40 || collect($tags)->contains(fn ($tag) => mb_strlen($tag) > 70)) {
                    $fail('Допускается до 40 навыков, каждый до 70 символов.');
                }
            }],
            'published' => 'required|boolean', 'visible_to_students' => 'sometimes|boolean',
        ];
    }
}
