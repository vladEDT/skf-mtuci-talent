<?php

namespace App\Modules\Auth\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StaffProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isStaff();
    }

    public function rules(): array
    {
        return ['first_name' => 'required|string|max:70', 'last_name' => 'required|string|max:70', 'position' => 'nullable|string|max:120', 'department' => 'nullable|string|max:160',
            'avatar' => 'sometimes|image|mimes:jpeg,png,webp|max:2048|dimensions:max_width=4096,max_height=4096', 'remove_avatar' => 'sometimes|boolean', 'role' => 'prohibited', 'email' => 'prohibited', 'password' => 'prohibited'];
    }
}
