<?php

namespace App\Modules\Vacancy\Http\Requests;

use App\Modules\Vacancy\Models\VacancyApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ChangeApplicationStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->managesVacancies();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_diff(array_keys(VacancyApplication::STATUSES), ['submitted']))],
            'revision' => 'required|integer|min:1',
            'rejection_reason' => ['exclude_unless:status,rejected', 'required', 'string', 'max:1000', 'regex:/\S/u'],
        ];
    }
}
