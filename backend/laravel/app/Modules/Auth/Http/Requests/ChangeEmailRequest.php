<?php

namespace App\Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ChangeEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return filled($this->user()?->password);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => 'required|string|email|max:254',
            'password' => 'required|string|max:72',
            'code' => $this->routeIs('account.email') ? 'required|digits:6' : 'prohibited',
            'role' => 'prohibited',
            'user_id' => 'prohibited',
        ];
    }
}
