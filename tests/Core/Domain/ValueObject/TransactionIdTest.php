<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\TransactionId;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class TransactionIdTest extends TestCase
{
    public function testTransactionIdCreation(): void
    {
        $transactionId = new TransactionId('txn-123');
        $this->assertEquals('txn-123', $transactionId->getValue());
    }

    public function testEmptyTransactionId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('TransactionId cannot be empty');
        new TransactionId('');
    }

    public function testWhitespaceTransactionId(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new TransactionId('   ');
    }

    public function testEquals(): void
    {
        $transactionId1 = new TransactionId('txn-123');
        $transactionId2 = new TransactionId('txn-123');
        $transactionId3 = new TransactionId('txn-456');
        
        $this->assertTrue($transactionId1->equals($transactionId2));
        $this->assertFalse($transactionId1->equals($transactionId3));
    }
}
