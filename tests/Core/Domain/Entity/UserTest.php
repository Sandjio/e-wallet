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
        $this->user = new User('1', 'test@example.com', 'password123', 'John', 'Doe', 100.0);
    }

    public function testUserCreation(): void
    {
        $this->assertEquals('1', $this->user->getId());
        $this->assertEquals('test@example.com', $this->user->getEmail());
        $this->assertEquals('password123', $this->user->getPassword());
        $this->assertEquals('John', $this->user->getFirstName());
        $this->assertEquals('Doe', $this->user->getLastName());
        $this->assertEquals(100.0, $this->user->getBalance());
        $this->assertNull($this->user->getUpdatedAt());
    }

    public function testGetFullName(): void
    {
        $this->assertEquals('John Doe', $this->user->getFullName());
    }

    public function testDeposit(): void
    {
        $this->user->deposit(50.0);
        $this->assertEquals(150.0, $this->user->getBalance());
        $this->assertNotNull($this->user->getUpdatedAt());
    }

    public function testDepositWithNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Deposit amount must be positive');
        $this->user->deposit(-10.0);
    }

    public function testDepositWithZeroAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->user->deposit(0);
    }

    public function testWithdraw(): void
    {
        $this->user->withdraw(30.0);
        $this->assertEquals(70.0, $this->user->getBalance());
        $this->assertNotNull($this->user->getUpdatedAt());
    }

    public function testWithdrawWithInsufficientBalance(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Insufficient balance');
        $this->user->withdraw(200.0);
    }

    public function testWithdrawWithNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Withdrawal amount must be positive');
        $this->user->withdraw(-10.0);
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

    public function testDefaultBalance(): void
    {
        $user = new User('2', 'user@example.com', 'pass', 'Jane', 'Smith');
        $this->assertEquals(0.0, $user->getBalance());
    }
}
