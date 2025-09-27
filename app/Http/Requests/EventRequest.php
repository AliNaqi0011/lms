<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\SanitizationService;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'title' => SanitizationService::sanitizeString($this->title ?? ''),
            'description' => SanitizationService::sanitizeHtml($this->description ?? ''),
            'event_time' => SanitizationService::sanitizeString($this->event_time ?? ''),
            'location' => SanitizationService::sanitizeString($this->location ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|max:2000|min:10',
            'event_date' => 'required|date|after:today',
            'event_time' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255'
        ];
    }
}