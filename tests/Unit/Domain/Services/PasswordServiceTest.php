<?php

namespace SlimSeed\Tests\Unit\Domain\Services;

use PHPUnit\Framework\TestCase;
use SlimSeed\Domain\Services\PasswordService;

class PasswordServiceTest extends TestCase
{
    private PasswordService $passwordService;

    protected function setUp(): void
    {
        $this->passwordService = new PasswordService();
    }

    public function testValidPassword(): void
    {
        $validPasswords = [
            'Password123',
            'MySecure123',
            'Test1234',
            'ValidPass123'
        ];

        foreach ($validPasswords as $password) {
            $this->assertTrue(
                $this->passwordService->isValidPassword($password),
                "Password '{$password}' should be valid"
            );
        }
    }

    public function testInvalidPassword(): void
    {
        $invalidPasswords = [
            'short',           // Too short
            'nouppercase123',  // No uppercase
            'NOLOWERCASE123',  // No lowercase
            'NoNumbers',       // No numbers
            '',                // Empty
            'a',               // Too short
            str_repeat('a', 101) // Too long
        ];

        foreach ($invalidPasswords as $password) {
            $this->assertFalse(
                $this->passwordService->isValidPassword($password),
                "Password '{$password}' should be invalid"
            );
        }
    }

    public function testValidEmail(): void
    {
        $validEmails = [
            'test@example.com',
            'user.name@domain.co.uk',
            'admin+test@company.org',
            'user123@test-domain.com'
        ];

        foreach ($validEmails as $email) {
            $this->assertTrue(
                $this->passwordService->isValidEmail($email),
                "Email '{$email}' should be valid"
            );
        }
    }

    public function testInvalidEmail(): void
    {
        $invalidEmails = [
            'invalid-email',
            '@domain.com',
            'user@',
            'user@domain',
            '',
            'user space@domain.com'
        ];

        foreach ($invalidEmails as $email) {
            $this->assertFalse(
                $this->passwordService->isValidEmail($email),
                "Email '{$email}' should be invalid"
            );
        }
    }

    public function testValidName(): void
    {
        $validNames = [
            'John Doe',
            'María García',
            'Jean-Pierre',
            'O\'Connor',
            'Li Wei',
            'A', // Minimum length
            str_repeat('A', 100) // Maximum length
        ];

        foreach ($validNames as $name) {
            $this->assertTrue(
                $this->passwordService->isValidName($name),
                "Name '{$name}' should be valid"
            );
        }
    }

    public function testInvalidName(): void
    {
        $invalidNames = [
            '', // Empty
            'A', // Too short (less than 2)
            str_repeat('A', 101), // Too long
            '   ', // Only spaces
            "\t\n" // Only whitespace
        ];

        foreach ($invalidNames as $name) {
            $this->assertFalse(
                $this->passwordService->isValidName($name),
                "Name '{$name}' should be invalid"
            );
        }
    }

    public function testGetPasswordValidationMessage(): void
    {
        $message = $this->passwordService->getPasswordValidationMessage();
        
        $this->assertIsString($message);
        $this->assertStringContainsString('8', $message);
        $this->assertStringContainsString('100', $message);
        $this->assertStringContainsString('mayúscula', $message);
        $this->assertStringContainsString('minúscula', $message);
        $this->assertStringContainsString('número', $message);
    }
}
