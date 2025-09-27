<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\SanitizationService;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'name' => SanitizationService::sanitizeString($this->name ?? ''),
            'course' => SanitizationService::sanitizeString($this->course ?? ''),
            'message' => SanitizationService::sanitizeString($this->message ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|min:2',
            'course' => 'nullable|string|max:255',
            'message' => 'required|string|max:1000|min:10',
            'rating' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'name.min' => 'Name must be at least 2 characters',
            'message.required' => 'Message is required',
            'message.min' => 'Message must be at least 10 characters',
            'rating.required' => 'Rating is required',
            'rating.between' => 'Rating must be between 1 and 5'
        ];
    }
}