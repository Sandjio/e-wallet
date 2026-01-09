<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\Entity;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class TransactionTest extends TestCase
{
    public function testCreditTransactionCreation(): void
    {
        $transaction = new Transaction(1234, 4567, 'credit', 100.0);
        
        $this->assertEquals(1234, $transaction->getId());
        $this->assertEquals(4567, $transaction->getWalletId());
        $this->assertEquals('credit', $transaction->getType());
        $this->assertEquals(100.0, $transaction->getAmount());
        $this->assertTrue($transaction->isCredit());
        $this->assertFalse($transaction->isDebit());
    }

    public function testDebitTransactionCreation(): void
    {
        $transaction = new Transaction(4321, 5678, 'debit', 50.0);
        
        $this->assertEquals('debit', $transaction->getType());
        $this->assertTrue($transaction->isDebit());
        $this->assertFalse($transaction->isCredit());
    }

    public function testInvalidTransactionType(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction type must be credit or debit');
        new Transaction(7890, 9876, 'invalid', 100.0);
    }

    public function testNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction amount must be positive');
        new Transaction(5906, 3409, 'credit', -100.0);
    }

    public function testZeroAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Transaction(3612, 9653, 'credit', 0);
    }
}
