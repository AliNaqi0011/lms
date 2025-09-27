<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\SanitizationService;

class SanitizationServiceTest extends TestCase
{
    public function test_sanitizes_html_input()
    {
        $input = '<script>alert("xss")</script>Hello World';
        $result = SanitizationService::sanitizeInput($input);
        
        $this->assertEquals('Hello World', $result);
    }

    public function test_sanitizes_email()
    {
        $input = 'test@example.com<script>';
        $result = SanitizationService::sanitizeInput($input, 'email');
        
        $this->assertEquals('test@example.com', $result);
    }

    public function test_sanitizes_array_input()
    {
        $input = ['<script>alert("xss")</script>', 'safe text'];
        $result = SanitizationService::sanitizeInput($input);
        
        $this->assertEquals(['', 'safe text'], $result);
    }

    public function test_validates_filename()
    {
        $filename = '../../../etc/passwd';
        $result = SanitizationService::sanitizeFilename($filename);
        
        $this->assertEquals('passwd', $result);
    }
}