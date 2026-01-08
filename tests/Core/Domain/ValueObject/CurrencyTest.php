<?php

namespace Emmanuel\EWallet\Tests\Core\Domain\ValueObject;

use Emmanuel\EWallet\Core\Domain\ValueObject\Currency;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class CurrencyTest extends TestCase
{
    public function testValidCurrencyCreation(): void
    {
        $currency = new Currency('USD');
        $this->assertEquals('USD', $currency->getCode());
    }

    public function testCurrencyCodeUppercase(): void
    {
        $currency = new Currency('usd');
        $this->assertEquals('USD', $currency->getCode());
    }

    public function testInvalidCurrency(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid currency code');
        new Currency('XYZ');
    }

    public function testEquals(): void
    {
        $currency1 = new Currency('USD');
        $currency2 = new Currency('USD');
        $currency3 = new Currency('EUR');
        
        $this->assertTrue($currency1->equals($currency2));
        $this->assertFalse($currency1->equals($currency3));
    }

    public function testAllValidCurrencies(): void
    {
        $validCurrencies = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD'];
        
        foreach ($validCurrencies as $code) {
            $currency = new Currency($code);
            $this->assertEquals($code, $currency->getCode());
        }
    }
}
