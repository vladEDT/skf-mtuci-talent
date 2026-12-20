<?php

namespace App\Modules\Student\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StudentIdsRequest extends FormRequest
{
    public function rules(): array
    {
        return ['ids' => ['required', 'array', 'list', 'min:1', 'max:3000', Rule::exists('students', 'id')->whereNull('deleted_at')->where('moderation_status', 'approved')], 'ids.*' => 'integer|min:1|distinct'];
    }
}
