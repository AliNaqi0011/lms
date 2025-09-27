<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\SanitizationService;

class BlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()->isAdmin();
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'title' => SanitizationService::sanitizeString($this->title ?? ''),
            'excerpt' => SanitizationService::sanitizeString($this->excerpt ?? ''),
            'content' => SanitizationService::sanitizeHtml($this->content ?? '', '<p><br><strong><em><ul><ol><li><h2><h3><blockquote>'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|min:5',
            'excerpt' => 'required|string|max:500|min:20',
            'content' => 'required|string|min:100',
            'status' => 'required|in:draft,published'
        ];
    }
}