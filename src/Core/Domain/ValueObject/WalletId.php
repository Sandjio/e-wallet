<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

class WalletId
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('WalletId cannot be empty');
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(WalletId $walletId): bool
    {
        return $this->value === $walletId->value;
    }
}
