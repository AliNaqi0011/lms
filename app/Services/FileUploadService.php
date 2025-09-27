<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    const ALLOWED_DOCUMENT_TYPES = ['pdf', 'doc', 'docx', 'txt'];
    const ALLOWED_VIDEO_TYPES = ['mp4', 'avi', 'mov', 'wmv'];
    
    const MAX_IMAGE_SIZE = 5120; // 5MB in KB
    const MAX_DOCUMENT_SIZE = 10240; // 10MB in KB
    const MAX_VIDEO_SIZE = 102400; // 100MB in KB

    public static function validateAndStore(UploadedFile $file, $type = 'image', $directory = 'uploads')
    {
        // Validate file type and size
        self::validateFile($file, $type);
        
        // Generate secure filename
        $filename = self::generateSecureFilename($file);
        
        // Store file
        $path = $file->storeAs($directory, $filename, 'public');
        
        return $path;
    }

    private static function validateFile(UploadedFile $file, $type)
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $sizeKB = $file->getSize() / 1024;

        switch ($type) {
            case 'image':
                if (!in_array($extension, self::ALLOWED_IMAGE_TYPES)) {
                    throw new \Exception('Invalid image type. Allowed: ' . implode(', ', self::ALLOWED_IMAGE_TYPES));
                }
                if ($sizeKB > self::MAX_IMAGE_SIZE) {
                    throw new \Exception('Image too large. Maximum size: ' . self::MAX_IMAGE_SIZE . 'KB');
                }
                break;
                
            case 'document':
                if (!in_array($extension, self::ALLOWED_DOCUMENT_TYPES)) {
                    throw new \Exception('Invalid document type. Allowed: ' . implode(', ', self::ALLOWED_DOCUMENT_TYPES));
                }
                if ($sizeKB > self::MAX_DOCUMENT_SIZE) {
                    throw new \Exception('Document too large. Maximum size: ' . self::MAX_DOCUMENT_SIZE . 'KB');
                }
                break;
                
            case 'video':
                if (!in_array($extension, self::ALLOWED_VIDEO_TYPES)) {
                    throw new \Exception('Invalid video type. Allowed: ' . implode(', ', self::ALLOWED_VIDEO_TYPES));
                }
                if ($sizeKB > self::MAX_VIDEO_SIZE) {
                    throw new \Exception('Video too large. Maximum size: ' . self::MAX_VIDEO_SIZE . 'KB');
                }
                break;
        }

        // Check for malicious content
        self::scanForMaliciousContent($file);
    }

    private static function generateSecureFilename(UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        return Str::random(40) . '.' . $extension;
    }

    private static function scanForMaliciousContent(UploadedFile $file)
    {
        $content = file_get_contents($file->getRealPath());
        
        // Check for PHP tags
        if (strpos($content, '<?php') !== false || strpos($content, '<?=') !== false) {
            throw new \Exception('File contains malicious content');
        }
        
        // Check for script tags
        if (stripos($content, '<script') !== false) {
            throw new \Exception('File contains malicious content');
        }
    }
}