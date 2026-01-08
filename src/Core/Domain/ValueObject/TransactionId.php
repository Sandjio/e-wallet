<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

class TransactionId
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('TransactionId cannot be empty');
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(TransactionId $transactionId): bool
    {
        return $this->value === $transactionId->value;
    }
}
