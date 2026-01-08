<?php

namespace Emmanuel\EWallet\Core\Domain\ValueObject;

class UserId
{
    private string $value;

    public function __construct(string $value)
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('UserId cannot be empty');
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(UserId $userId): bool
    {
        return $this->value === $userId->value;
    }
}
