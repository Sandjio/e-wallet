<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\Entity;

use Emmanuel\EWallet\Core\Domain\Entity\Wallet;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class WalletTest extends TestCase
{
    private Wallet $wallet;

    protected function setUp(): void
    {
        $this->wallet = new Wallet('wallet-1', 'user-1', 500.0);
    }

    public function testWalletCreation(): void
    {
        $this->assertEquals('wallet-1', $this->wallet->getId());
        $this->assertEquals('user-1', $this->wallet->getUserId());
        $this->assertEquals(500.0, $this->wallet->getBalance());
        $this->assertNull($this->wallet->getUpdatedAt());
    }

    public function testDefaultBalance(): void
    {
        $wallet = new Wallet('wallet-2', 'user-2');
        $this->assertEquals(0.0, $wallet->getBalance());
    }

    public function testCredit(): void
    {
        $this->wallet->credit(100.0);
        $this->assertEquals(600.0, $this->wallet->getBalance());
        $this->assertNotNull($this->wallet->getUpdatedAt());
    }

    public function testCreditWithNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Credit amount must be positive');
        $this->wallet->credit(-50.0);
    }

    public function testCreditWithZeroAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->wallet->credit(0);
    }

    public function testDebit(): void
    {
        $this->wallet->debit(200.0);
        $this->assertEquals(300.0, $this->wallet->getBalance());
        $this->assertNotNull($this->wallet->getUpdatedAt());
    }

    public function testDebitWithInsufficientBalance(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Insufficient balance');
        $this->wallet->debit(1000.0);
    }

    public function testDebitWithNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Debit amount must be positive');
        $this->wallet->debit(-50.0);
    }
}
