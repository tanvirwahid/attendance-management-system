<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShiftUpdateRequest extends FormRequest
{
    use FailedValidationTrait;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->id;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('shifts', 'name')->ignore($id),
            ],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'break_duration' => ['sometimes', 'integer', 'min:0'],
            'late_grace_period' => ['sometimes', 'integer', 'min:0'],
            'early_leave_grace_period' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
