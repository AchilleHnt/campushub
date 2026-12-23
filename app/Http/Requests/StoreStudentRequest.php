<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:40',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email|unique:students,email|unique:users,email',
            'phone' => 'required|string',
            'date_of_birth' => 'required|date',
            'student_number' => 'required|string|unique:students,student_number',
            'level' => 'required|string',
            'program' => 'required|string'
        ];
    }
}
