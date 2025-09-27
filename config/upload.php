<?php

return [
    'max_size' => env('MAX_UPLOAD_SIZE', 5120), // KB
    'allowed_images' => explode(',', env('ALLOWED_IMAGE_TYPES', 'jpeg,png,jpg,webp')),
    'allowed_documents' => explode(',', env('ALLOWED_DOCUMENT_TYPES', 'pdf,doc,docx')),
    'backup_retention_days' => env('BACKUP_RETENTION_DAYS', 30),
    'backup_path' => env('BACKUP_PATH', 'storage/app/backups'),
];