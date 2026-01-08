<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

class TransactionType
{
    private const CREDIT = 'credit';
    private const DEBIT = 'debit';
    
    private string $value;

    private function __construct(string $value)
    {
        $this->value = $value;
    }

    public static function credit(): self
    {
        return new self(self::CREDIT);
    }

    public static function debit(): self
    {
        return new self(self::DEBIT);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function isCredit(): bool
    {
        return $this->value === self::CREDIT;
    }

    public function isDebit(): bool
    {
        return $this->value === self::DEBIT;
    }

    public function equals(TransactionType $type): bool
    {
        return $this->value === $type->value;
    }
}
