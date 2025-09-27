<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\SanitizationService;

class HeroSectionRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'title' => SanitizationService::sanitizeString($this->title ?? ''),
            'subtitle' => SanitizationService::sanitizeString($this->subtitle ?? ''),
            'primary_button_text' => SanitizationService::sanitizeString($this->primary_button_text ?? ''),
            'primary_button_link' => SanitizationService::sanitizeUrl($this->primary_button_link ?? ''),
            'secondary_button_text' => SanitizationService::sanitizeString($this->secondary_button_text ?? ''),
            'secondary_button_link' => SanitizationService::sanitizeUrl($this->secondary_button_link ?? ''),
        ]);
    }

    public function rules()
    {
        return [
            'page' => 'required|string|in:home,about,courses,contact',
            'title' => 'required|string|max:255|min:3',
            'subtitle' => 'required|string|max:500|min:10',
            'primary_button_text' => 'nullable|string|max:50',
            'primary_button_link' => 'nullable|url|max:255',
            'secondary_button_text' => 'nullable|string|max:50',
            'secondary_button_link' => 'nullable|url|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120|dimensions:min_width=800,min_height=600',
            'is_active' => 'boolean'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Hero section title is required',
            'title.min' => 'Title must be at least 3 characters',
            'subtitle.required' => 'Subtitle is required',
            'subtitle.min' => 'Subtitle must be at least 10 characters',
            'background_image.image' => 'Background must be a valid image file',
            'background_image.max' => 'Image size cannot exceed 5MB',
            'background_image.dimensions' => 'Image must be at least 800x600 pixels'
        ];
    }
}