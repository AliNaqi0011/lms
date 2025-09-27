<?php

namespace App\Traits;

trait SecureInput
{
    /**
     * Sanitize input data to prevent XSS attacks
     */
    protected function sanitizeInput($data)
    {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        
        if (is_string($data)) {
            // Remove script tags and encode special characters
            $data = strip_tags($data, '<p><br><strong><em><ul><ol><li>');
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return trim($data);
        }
        
        return $data;
    }

    /**
     * Validate and sanitize database input
     */
    protected function sanitizeDbInput($input)
    {
        if (is_string($input)) {
            // Remove potential SQL injection characters
            $input = str_replace(['--', ';', '/*', '*/', 'xp_', 'sp_'], '', $input);
            return $this->sanitizeInput($input);
        }
        
        return $input;
    }

    /**
     * Sanitize file upload input
     */
    protected function sanitizeFileName($filename)
    {
        // Remove directory traversal attempts
        $filename = basename($filename);
        // Remove special characters except dots and hyphens
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
        return $filename;
    }
}