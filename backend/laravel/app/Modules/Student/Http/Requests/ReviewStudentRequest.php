<?php

namespace App\Modules\Student\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReviewStudentRequest extends FormRequest
{
    public function rules(): array
    {
        return ['status' => 'required|in:approved,rejected', 'reason' => 'nullable|required_if:status,rejected|string|max:500', 'revision' => 'required|integer|min:1'];
    }
}
