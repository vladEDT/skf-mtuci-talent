<?php

namespace App\Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return ['email' => 'required|string|email|max:254', 'code' => 'required|digits:6', 'role' => 'prohibited',
            'password' => ['required', 'string', 'confirmed', 'min:10', function ($attribute, $value, $fail) {
                if (is_string($value) && (strlen($value) > 72 || str_contains($value, "\0"))) {
                    $fail('Недопустимый пароль.');
                }
            }]];
    }
}
