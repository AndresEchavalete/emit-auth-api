<?php

namespace SlimSeed\Tests\Unit\Domain\Entities;

use PHPUnit\Framework\TestCase;
use SlimSeed\Domain\Entities\User;

class UserTest extends TestCase
{
    public function testUserCreation(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $this->assertEquals('test@example.com', $user->getEmail());
        $this->assertEquals('Test User', $user->getName());
        $this->assertTrue($user->isActive());
        $this->assertFalse($user->isVerified());
        $this->assertNull($user->getVerificationToken());
        $this->assertNull($user->getEmailVerifiedAt());
        $this->assertNull($user->getPasswordResetToken());
        $this->assertNull($user->getPasswordResetExpires());
    }

    public function testPasswordVerification(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $this->assertTrue($user->verifyPassword('Password123'));
        $this->assertFalse($user->verifyPassword('wrongpassword'));
        $this->assertFalse($user->verifyPassword(''));
    }

    public function testGenerateVerificationToken(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $this->assertNull($user->getVerificationToken());
        
        $user->generateVerificationToken();
        
        $this->assertNotNull($user->getVerificationToken());
        $this->assertEquals(64, strlen($user->getVerificationToken())); // 32 bytes = 64 hex chars
    }

    public function testVerifyEmail(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $user->generateVerificationToken();
        $token = $user->getVerificationToken();

        $this->assertFalse($user->isVerified());
        $this->assertNull($user->getEmailVerifiedAt());

        $user->verifyEmail();

        $this->assertTrue($user->isVerified());
        $this->assertNull($user->getVerificationToken());
        $this->assertNotNull($user->getEmailVerifiedAt());
    }

    public function testGeneratePasswordResetToken(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $this->assertNull($user->getPasswordResetToken());
        $this->assertNull($user->getPasswordResetExpires());

        $user->generatePasswordResetToken();

        $this->assertNotNull($user->getPasswordResetToken());
        $this->assertNotNull($user->getPasswordResetExpires());
        $this->assertEquals(64, strlen($user->getPasswordResetToken()));
        
        // Token should expire in 1 hour
        $expectedExpiry = new \DateTime('+1 hour');
        $actualExpiry = $user->getPasswordResetExpires();
        $this->assertLessThan(5, abs($expectedExpiry->getTimestamp() - $actualExpiry->getTimestamp()));
    }

    public function testResetPassword(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'OldPassword123'
        );

        $user->generatePasswordResetToken();
        $token = $user->getPasswordResetToken();

        $this->assertTrue($user->verifyPassword('OldPassword123'));
        $this->assertFalse($user->verifyPassword('NewPassword123'));

        $user->resetPassword('NewPassword123');

        $this->assertFalse($user->verifyPassword('OldPassword123'));
        $this->assertTrue($user->verifyPassword('NewPassword123'));
        $this->assertNull($user->getPasswordResetToken());
        $this->assertNull($user->getPasswordResetExpires());
    }

    public function testIsPasswordResetTokenValid(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        // No token set
        $this->assertFalse($user->isPasswordResetTokenValid());

        // Valid token
        $user->generatePasswordResetToken();
        $this->assertTrue($user->isPasswordResetTokenValid());

        // Expired token
        $user->generatePasswordResetToken();
        $user->passwordResetExpires = new \DateTime('-1 hour');
        $this->assertFalse($user->isPasswordResetTokenValid());
    }

    public function testToArray(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123',
            id: 1,
            isActive: true,
            isVerified: false
        );

        $userArray = $user->toArray();

        $this->assertEquals(1, $userArray['id']);
        $this->assertEquals('test@example.com', $userArray['email']);
        $this->assertEquals('Test User', $userArray['name']);
        $this->assertTrue($userArray['isActive']);
        $this->assertFalse($userArray['isVerified']);
        $this->assertArrayHasKey('createdAt', $userArray);
        $this->assertArrayHasKey('updatedAt', $userArray);
    }

    public function testFromArray(): void
    {
        $data = [
            'id' => 1,
            'email' => 'test@example.com',
            'name' => 'Test User',
            'isActive' => true,
            'isVerified' => false,
            'verificationToken' => 'abc123',
            'emailVerifiedAt' => '2023-01-01 12:00:00',
            'passwordResetToken' => 'def456',
            'passwordResetExpires' => '2023-01-01 13:00:00',
            'createdAt' => '2023-01-01 10:00:00',
            'updatedAt' => '2023-01-01 11:00:00'
        ];

        $user = User::fromArray($data);

        $this->assertEquals(1, $user->getId());
        $this->assertEquals('test@example.com', $user->getEmail());
        $this->assertEquals('Test User', $user->getName());
        $this->assertTrue($user->isActive());
        $this->assertFalse($user->isVerified());
        $this->assertEquals('abc123', $user->getVerificationToken());
        $this->assertEquals('def456', $user->getPasswordResetToken());
    }

    public function testUpdateName(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Old Name',
            password: 'Password123'
        );

        $this->assertEquals('Old Name', $user->getName());
        $this->assertNull($user->getUpdatedAt());

        $user->updateName('New Name');

        $this->assertEquals('New Name', $user->getName());
        $this->assertNotNull($user->getUpdatedAt());
    }

    public function testDeactivateAndActivate(): void
    {
        $user = new User(
            email: 'test@example.com',
            name: 'Test User',
            password: 'Password123'
        );

        $this->assertTrue($user->isActive());

        $user->deactivate();
        $this->assertFalse($user->isActive());
        $this->assertNotNull($user->getUpdatedAt());

        $user->activate();
        $this->assertTrue($user->isActive());
    }
}