<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class Wallet
{
    private string $id;
    private string $userId;
    private float $balance;
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(string $id, string $userId, float $balance = 0.0)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->balance = $balance;
        $this->createdAt = new DateTime();
        $this->updatedAt = null;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getUserId(): string
    {
        return $this->userId;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function credit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Credit amount must be positive');
        }
        $this->balance += $amount;
        $this->updatedAt = new DateTime();
    }

    public function debit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Debit amount must be positive');
        }
        if ($amount > $this->balance) {
            throw new \InvalidArgumentException('Insufficient balance');
        }
        $this->balance -= $amount;
        $this->updatedAt = new DateTime();
    }
}
