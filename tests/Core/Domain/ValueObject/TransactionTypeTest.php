<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\TransactionType;
use PHPUnit\Framework\TestCase;

class TransactionTypeTest extends TestCase
{
    public function testCreditType(): void
    {
        $type = TransactionType::credit();
        
        $this->assertEquals('credit', $type->getValue());
        $this->assertTrue($type->isCredit());
        $this->assertFalse($type->isDebit());
    }

    public function testDebitType(): void
    {
        $type = TransactionType::debit();
        
        $this->assertEquals('debit', $type->getValue());
        $this->assertTrue($type->isDebit());
        $this->assertFalse($type->isCredit());
    }

    public function testEquals(): void
    {
        $credit1 = TransactionType::credit();
        $credit2 = TransactionType::credit();
        $debit = TransactionType::debit();
        
        $this->assertTrue($credit1->equals($credit2));
        $this->assertFalse($credit1->equals($debit));
    }
}
