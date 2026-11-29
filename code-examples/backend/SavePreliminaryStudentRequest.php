<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePreliminaryStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->route('student')
            ? $this->user()->can('update', $this->route('student'))
            : $this->user()->can('create', Student::class);
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'school_level' => ['nullable', Rule::in([...array_map(fn ($grade) => 'grade_'.$grade, range(1, 12)), 'graduated', 'other'])],
        ];
    }

    public function messages(): array
    {
        return ['required' => __('registration.required'), 'school_level.in' => __('registration.school_level')];
    }
}
