<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SecureEnrollmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => 'required|integer|exists:courses,id',
            'student_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'student_email' => 'required|email:rfc,dns|max:255',
            'student_phone' => 'nullable|string|max:20|regex:/^[\+]?[0-9\s\-\(\)]+$/',
        ];
    }

    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course.',
            'course_id.exists' => 'The selected course is not available.',
            'student_name.required' => 'Student name is required.',
            'student_name.regex' => 'Student name can only contain letters and spaces.',
            'student_email.required' => 'Email address is required.',
            'student_email.email' => 'Please provide a valid email address.',
            'student_phone.regex' => 'Please provide a valid phone number.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'student_name' => trim($this->student_name),
            'student_email' => strtolower(trim($this->student_email)),
            'student_phone' => $this->student_phone ? trim($this->student_phone) : null,
        ]);
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}