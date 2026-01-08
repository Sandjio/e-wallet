<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\Entity;

use Emmanuel\EWallet\Core\Domain\Entity\User;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        $this->user = new User(1, 'test@example.com', 'password123', 'John', 'Doe', '237123456789');
    }

    public function testUserCreation(): void
    {
        $this->assertEquals(1, $this->user->getId());
        $this->assertEquals('test@example.com', $this->user->getEmail());
        $this->assertEquals('password123', $this->user->getPassword());
        $this->assertEquals('John', $this->user->getFirstName());
        $this->assertEquals('Doe', $this->user->getLastName());
        $this->assertEquals('237123456789', $this->user->getOrangeMoneyNumber());
        $this->assertNull($this->user->getUpdatedAt());
    }

    public function testGetFullName(): void
    {
        $this->assertEquals('John Doe', $this->user->getFullName());
    }

    public function testVerifyPassword(): void
    {
        $hashedPassword = password_hash('password123', PASSWORD_DEFAULT);
        $user = new User(1, 'test@example.com', $hashedPassword, 'John', 'Doe', '237123456789');
        
        $this->assertTrue($user->verifyPassword('password123'));
        $this->assertFalse($user->verifyPassword('wrongpassword'));
    }

    public function testUpdateEmail(): void
    {
        $this->user->updateEmail('newemail@example.com');
        $this->assertEquals('newemail@example.com', $this->user->getEmail());
        $this->assertNotNull($this->user->getUpdatedAt());
    }

    public function testUpdatePassword(): void
    {
        $this->user->updatePassword('newpassword456');
        $this->assertEquals('newpassword456', $this->user->getPassword());
        $this->assertNotNull($this->user->getUpdatedAt());
    }

    public function testOrangeMoneyNumber(): void
    {
        $this->assertEquals('237123456789', $this->user->getOrangeMoneyNumber());
    }
}
