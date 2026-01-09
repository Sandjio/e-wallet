<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class Transaction
{
    private int $id;
    private int $walletId;
    private string $type;
    private float $amount;
    private string $orangeMoneyNumber;
    private DateTime $createdAt;

    public function __construct(int $id, int $walletId, string $type, float $amount, string $orangeMoneyNumber = '', ?DateTime $createdAt = null)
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
        $this->orangeMoneyNumber = $orangeMoneyNumber;
        $this->createdAt = $createdAt ?? new DateTime();
    }

    public static function create(int $walletId, string $type, float $amount, string $orangeMoneyNumber = ''): self
    {
        return new self(0, $walletId, $type, $amount, $orangeMoneyNumber);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getWalletId(): int
    {
        return $this->walletId;
    }

    public function getOrangeMoneyNumber(): string
    {
        return $this->orangeMoneyNumber;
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
