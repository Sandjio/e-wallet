<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\Entity;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class TransactionTest extends TestCase
{
    public function testCreditTransactionCreation(): void
    {
        $transaction = new Transaction('txn-1', 'wallet-1', 'credit', 100.0);
        
        $this->assertEquals('txn-1', $transaction->getId());
        $this->assertEquals('wallet-1', $transaction->getWalletId());
        $this->assertEquals('credit', $transaction->getType());
        $this->assertEquals(100.0, $transaction->getAmount());
        $this->assertTrue($transaction->isCredit());
        $this->assertFalse($transaction->isDebit());
    }

    public function testDebitTransactionCreation(): void
    {
        $transaction = new Transaction('txn-2', 'wallet-2', 'debit', 50.0);
        
        $this->assertEquals('debit', $transaction->getType());
        $this->assertTrue($transaction->isDebit());
        $this->assertFalse($transaction->isCredit());
    }

    public function testInvalidTransactionType(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction type must be credit or debit');
        new Transaction('txn-3', 'wallet-3', 'invalid', 100.0);
    }

    public function testNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Transaction amount must be positive');
        new Transaction('txn-4', 'wallet-4', 'credit', -100.0);
    }

    public function testZeroAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Transaction('txn-5', 'wallet-5', 'credit', 0);
    }
}
