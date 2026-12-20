<?php

namespace App\Modules\Shortlist\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ShareRequest extends FormRequest
{
    public function rules(): array
    {
        return ['recipient_id' => ['required', 'integer', Rule::notIn([$this->user()->id]), Rule::exists('users', 'id')->where('role', 'staff')]];
    }
}
