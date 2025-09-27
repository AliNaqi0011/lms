<?php

namespace Tests\Unit;

use App\Traits\SecureInput;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use SecureInput;

    public function test_sanitize_input_removes_script_tags()
    {
        $maliciousInput = '<script>alert("xss")</script>Hello World';
        $sanitized = $this->sanitizeInput($maliciousInput);
        
        $this->assertStringNotContainsString('<script>', $sanitized);
        $this->assertStringContainsString('Hello World', $sanitized);
    }

    public function test_sanitize_input_encodes_special_characters()
    {
        $input = '<div>Test & "quotes"</div>';
        $sanitized = $this->sanitizeInput($input);
        
        $this->assertStringContainsString('&amp;', $sanitized);
        $this->assertStringContainsString('&quot;', $sanitized);
    }

    public function test_sanitize_db_input_removes_sql_injection_attempts()
    {
        $maliciousInput = "'; DROP TABLE users; --";
        $sanitized = $this->sanitizeDbInput($maliciousInput);
        
        $this->assertStringNotContainsString('--', $sanitized);
        $this->assertStringNotContainsString(';', $sanitized);
    }

    public function test_sanitize_filename_removes_directory_traversal()
    {
        $maliciousFilename = '../../../etc/passwd';
        $sanitized = $this->sanitizeFileName($maliciousFilename);
        
        $this->assertEquals('passwd', $sanitized);
    }

    public function test_sanitize_array_input()
    {
        $input = [
            'name' => '<script>alert("xss")</script>John',
            'email' => 'test@example.com',
            'nested' => [
                'value' => '<div>Test</div>'
            ]
        ];
        
        $sanitized = $this->sanitizeInput($input);
        
        $this->assertStringNotContainsString('<script>', $sanitized['name']);
        $this->assertEquals('test@example.com', $sanitized['email']);
        $this->assertStringContainsString('Test', $sanitized['nested']['value']);
    }
}