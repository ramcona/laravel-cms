<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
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
        $rules = [
            'name' => 'required|string|max:255',
            'employee_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('employees')->ignore($this->employee),
            ],
            'phone_number' => 'nullable|string|max:20',
            'bidang_id' => 'nullable|exists:bidangs,id',
            'type' => ['required', Rule::in(['STAFF', 'MANAGER', 'EMPLOYEE', 'SUPERVISOR', 'EXTERNAL'])],
            'ultg_id' => 'required|exists:ultgs,id',
            'image_profile' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        if ($this->isMethod('post')) { // For create
            $rules['password'] = 'required|string|min:8|confirmed';
        } elseif ($this->isMethod('put')) { // For update
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        return $rules;
    }
}