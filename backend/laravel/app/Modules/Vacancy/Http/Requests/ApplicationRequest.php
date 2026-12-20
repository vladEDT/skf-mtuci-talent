<?php

namespace App\Modules\Vacancy\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->user()->isStaff();
    }

    public function rules(): array
    {
        return ['message' => 'nullable|string|max:1000', 'user_id' => 'prohibited', 'student_id' => 'prohibited'];
    }
}
