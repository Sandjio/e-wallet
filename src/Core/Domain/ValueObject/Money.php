<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

final class Money
{
    private float $amount;
    private Currency $currency;

    public function __construct(float $amount, Currency $currency)
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException('Amount cannot be negative');
        }
        $this->amount = $amount;
        $this->currency = $currency;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): Currency
    {
        return $this->currency;
    }

    public function add(Money $money): Money
    {
        if ($this->currency !== $money->currency) {
            throw new \InvalidArgumentException('Cannot add different currencies');
        }
        return new Money($this->amount + $money->amount, $this->currency);
    }

    public function subtract(Money $money): Money
    {
        if ($this->currency !== $money->currency) {
            throw new \InvalidArgumentException('Cannot subtract different currencies');
        }
        return new Money($this->amount - $money->amount, $this->currency);
    }

    public function equals(Money $money): bool
    {
        return $this->amount === $money->amount && $this->currency === $money->currency;
    }

    public function isGreaterThan(Money $money): bool
    {
        if ($this->currency !== $money->currency) {
            throw new \InvalidArgumentException('Cannot compare different currencies');
        }
        return $this->amount > $money->amount;
    }
}
