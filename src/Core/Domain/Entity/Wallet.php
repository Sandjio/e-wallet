<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class Wallet
{
    private int $id;
    private int $userId;
    private float $balance;
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(int $id, int $userId, float $balance = 0.0)
    {
        $this->id = $id;
        $this->userId = $userId;
        $this->balance = $balance;
        $this->createdAt = new DateTime();
        $this->updatedAt = null;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUserId(): int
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
