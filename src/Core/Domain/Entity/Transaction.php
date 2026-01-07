<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class Transaction
{
    private string $id;
    private string $walletId;
    private string $type;
    private float $amount;
    private DateTime $createdAt;

    public function __construct(string $id, string $walletId, string $type, float $amount)
    {
        if (!in_array($type, ['credit', 'debit'])) {
            throw new \InvalidArgumentException('Transaction type must be credit or debit');
        }
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Transaction amount must be positive');
        }
        $this->id = $id;
        $this->walletId = $walletId;
        $this->type = $type;
        $this->amount = $amount;
        $this->createdAt = new DateTime();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getWalletId(): string
    {
        return $this->walletId;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function isCredit(): bool
    {
        return $this->type === 'credit';
    }

    public function isDebit(): bool
    {
        return $this->type === 'debit';
    }
}
