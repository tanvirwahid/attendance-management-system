<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeUpdateRequest extends FormRequest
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
            'first_name' => ['sometimes', 'string', 'max:100'],
            'last_name' => ['sometimes', 'string', 'max:100'],
            'employee_no' => ['sometimes', 'string', 'max:50', Rule::unique('employees', 'employee_no')->ignore($id)],
            'phone' => ['sometimes', 'string', 'max:20', Rule::unique('employees', 'phone')->ignore($id)],
            'email' => ['sometimes', 'string', 'email', 'max:150', Rule::unique('employees', 'email')->ignore($id)],
            'designation' => ['sometimes', 'string', 'max:100'],
            'department' => ['sometimes', 'string', 'max:100'],
        ];
    }
}
