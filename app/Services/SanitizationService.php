<?php

namespace App\Services;

class SanitizationService
{
    public static function sanitizeInput($input, $type = 'string')
    {
        if (is_array($input)) {
            return array_map(fn($item) => self::sanitizeInput($item, $type), $input);
        }

        switch ($type) {
            case 'html':
                return self::sanitizeHtml($input);
            case 'email':
                return filter_var($input, FILTER_SANITIZE_EMAIL);
            case 'url':
                return filter_var($input, FILTER_SANITIZE_URL);
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            default:
                return htmlspecialchars(strip_tags($input), ENT_QUOTES, 'UTF-8');
        }
    }

    public static function sanitizeHtml($input)
    {
        $allowedTags = config('security.sanitization.allowed_tags', '');
        return strip_tags($input, $allowedTags);
    }

    public static function validateFileUpload($file)
    {
        $allowedExtensions = config('security.file_upload.allowed_extensions', []);
        $maxSize = config('security.file_upload.max_file_size', 10485760);

        if (!$file->isValid()) {
            throw new \Exception('Invalid file upload');
        }

        if ($file->getSize() > $maxSize) {
            throw new \Exception('File size exceeds maximum allowed size');
        }

        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, $allowedExtensions)) {
            throw new \Exception('File type not allowed');
        }

        return true;
    }

    public static function sanitizeFilename($filename)
    {
        // Remove any path traversal attempts
        $filename = basename($filename);
        
        // Remove special characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
        
        // Limit length
        return substr($filename, 0, 255);
    }
}