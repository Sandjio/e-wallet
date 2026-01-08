<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

final class Currency
{
    private const VALID_CURRENCIES = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'XAF'];
    
    private string $code;

    public function __construct(string $code)
    {
        $code = strtoupper($code);
        if (!in_array($code, self::VALID_CURRENCIES)) {
            throw new \InvalidArgumentException('Invalid currency code');
        }
        $this->code = $code;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function equals(Currency $currency): bool
    {
        return $this->code === $currency->code;
    }
}
