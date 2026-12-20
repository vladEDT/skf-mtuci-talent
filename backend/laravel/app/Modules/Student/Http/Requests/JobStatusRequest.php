<?php

namespace App\Modules\Student\Http\Requests;

use App\Modules\Student\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class JobStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return ['job_status' => ['required', Rule::in(array_keys(Student::JOB_STATUSES))]];
    }
}
