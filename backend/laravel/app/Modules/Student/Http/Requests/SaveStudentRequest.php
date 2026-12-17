<?php

namespace App\Modules\Student\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SaveStudentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:180',
            'study_group' => 'required|string|max:40',
            'course' => 'required|integer|between:1,6',
            'program' => 'required|string|max:200',
            'skills' => 'required|array|max:40',
            'skills.*' => 'required|string|max:70|distinct:ignore_case',
            'tools' => 'sometimes|array|max:40',
            'tools.*' => 'required|string|max:70|distinct:ignore_case',
            'experience' => 'nullable|string|max:5000',
            'interests' => 'nullable|string|max:1000',
            'achievements' => 'nullable|string|max:3000',
            'resume' => [$this->route('student') ? 'nullable' : 'required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:5120'],
            'experience_months' => 'nullable|integer|between:0,600', 'hackathon' => 'boolean', 'contest' => 'boolean',
            'download_allowed' => 'sometimes|boolean',
            'owner_email' => 'prohibited',
            'user_id' => 'prohibited', 'role' => 'prohibited',
        ];
    }
}
