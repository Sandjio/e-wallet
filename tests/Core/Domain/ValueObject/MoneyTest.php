<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\Money;
use Emmanuel\EWallet\Core\Domain\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class MoneyTest extends TestCase
{
    public function testMoneyCreation(): void
    {
        $currency = new Currency('USD');
        $money = new Money(100.0, $currency);
        
        $this->assertEquals(100.0, $money->getAmount());
        $this->assertEquals($currency, $money->getCurrency());
    }

    public function testDefaultCurrency(): void
    {
        $currency = new Currency('USD');
        $money = new Money(50.0, $currency);
        $this->assertEquals($currency, $money->getCurrency());
    }

    public function testNegativeAmount(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Amount cannot be negative');
        new Money(-10.0, new Currency('USD'));
    }

    public function testAdd(): void
    {
        $currency = new Currency('USD');
        $money1 = new Money(100.0, $currency);
        $money2 = new Money(50.0, $currency);
        $result = $money1->add($money2);
        
        $this->assertEquals(150.0, $result->getAmount());
        $this->assertEquals($currency, $result->getCurrency());
    }

    public function testAddDifferentCurrencies(): void
    {
        $currency1 = new Currency('USD');
        $currency2 = new Currency('EUR');
        $money1 = new Money(100.0, $currency1);
        $money2 = new Money(50.0, $currency2);
        
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot add different currencies');
        $money1->add($money2);
    }

    public function testSubtract(): void
    {
        $currency = new Currency('USD');
        $money1 = new Money(100.0, $currency);
        $money2 = new Money(30.0, $currency);
        $result = $money1->subtract($money2);
        
        $this->assertEquals(70.0, $result->getAmount());
    }

    public function testSubtractDifferentCurrencies(): void
    {
        $currency1 = new Currency('USD');
        $currency2 = new Currency('EUR');
        $money1 = new Money(100.0, $currency1);
        $money2 = new Money(30.0, $currency2);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot subtract different currencies');
        $money1->subtract($money2);
    }

    public function testEquals(): void
    {
        $currency = new Currency('USD');
        $money1 = new Money(100.0, $currency);
        $money2 = new Money(100.0, $currency);
        $money3 = new Money(50.0, $currency);
        
        $this->assertTrue($money1->equals($money2));
        $this->assertFalse($money1->equals($money3));
    }

    public function testIsGreaterThan(): void
    {
        $currency = new Currency('USD');
        $money1 = new Money(100.0, $currency);
        $money2 = new Money(50.0, $currency);
        
        $this->assertTrue($money1->isGreaterThan($money2));
        $this->assertFalse($money2->isGreaterThan($money1));
    }

    public function testIsGreaterThanDifferentCurrencies(): void
    {
        $currency1 = new Currency('USD');
        $currency2 = new Currency('EUR');
        $money1 = new Money(100.0, $currency1);
        $money2 = new Money(50.0, $currency2);
        
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Cannot compare different currencies');
        $money1->isGreaterThan($money2);
    }
}
