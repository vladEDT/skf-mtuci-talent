<?php

namespace App\Modules\Student\Http\Requests;

use App\Modules\Student\Models\Student;
use App\Modules\Student\Support\Portfolio;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class SaveStudentRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        foreach (['projects', 'jobs', 'events'] as $key) {
            if (is_string($this->input($key))) {
                $rows = json_decode($this->input($key), true);
                if (is_array($rows)) {
                    $this->merge([$key => $rows]);
                }
            }
        }
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $events = $this->input('events', []);
            $known = array_column($this->route('student')?->events ?? [], 'diploma');
            foreach ($events as $event) {
                if (isset($event['diploma']) && ! in_array($event['diploma'], $known, true)) {
                    $validator->errors()->add('events', 'Диплом недоступен. Обновите анкету.');
                }
            }
            foreach ($this->file('diplomas', []) as $i => $file) {
                $valid = $file->getMimeType() === 'application/pdf' ? file_get_contents($file->getRealPath(), false, null, 0, 5) === '%PDF-' : @getimagesize($file->getRealPath()) !== false;
                if (! $valid) {
                    $validator->errors()->add("diplomas.$i", 'Не удалось прочитать диплом.');
                }

                if (! isset($events[$i])) {
                    $validator->errors()->add('events', 'Для диплома нужно указать мероприятие.');
                }
            }
        }];
    }

    public function rules(): array
    {
        return Portfolio::rules() + [
            'diplomas' => 'sometimes|array|max:15',
            'diplomas.*' => ['required', 'file', 'mimetypes:application/pdf,image/jpeg,image/png,image/webp', 'extensions:pdf,jpg,jpeg,png,webp', 'max:5120'],

            'avatar' => 'sometimes|image|mimes:jpeg,png,webp|max:2048|dimensions:max_width=4096,max_height=4096',
            'job_status' => ['nullable', Rule::in(array_keys(Student::JOB_STATUSES))],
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
            'moderation_status' => 'prohibited', 'moderation_reason' => 'prohibited', 'revision' => 'prohibited', 'user_id' => 'prohibited', 'role' => 'prohibited',
        ];
    }
}
