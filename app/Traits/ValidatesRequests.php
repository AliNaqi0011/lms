<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

trait ValidatesRequests
{
    protected function validateRequest(Request $request, array $rules, array $messages = []): array
    {
        $validator = Validator::make($request->all(), $rules, $messages);
        
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        
        return $validator->validated();
    }
    
    protected function validateAndSanitize(Request $request, array $rules, array $messages = []): array
    {
        $validated = $this->validateRequest($request, $rules, $messages);
        
        // Apply sanitization to string fields
        foreach ($validated as $key => $value) {
            if (is_string($value)) {
                $validated[$key] = htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
            }
        }
        
        return $validated;
    }
}