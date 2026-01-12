<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

/**
 * Represents a payment request to an external provider (e.g., Orange Money).
 * 
 * This entity tracks the lifecycle of a payment initiated with an external
 * payment gateway. It maintains the provider reference and status separately
 * from the transaction to allow for idempotent webhook processing.
 */
class PaymentRequest
{
    private int $id;
    private int $walletId;
    private int $transactionId;
    private string $provider;
    private string $providerReference;
    private string $status;
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        int $id,
        int $walletId,
        int $transactionId,
        string $provider,
        string $providerReference,
        string $status = 'PENDING',
        ?DateTime $createdAt = null,
        ?DateTime $updatedAt = null
    ) {
        if (!in_array($status, ['PENDING', 'SUCCESS', 'FAILED'], true)) {
            throw new \InvalidArgumentException('Invalid payment request status');
        }
        $this->id = $id;
        $this->walletId = $walletId;
        $this->transactionId = $transactionId;
        $this->provider = $provider;
        $this->providerReference = $providerReference;
        $this->status = $status;
        $this->createdAt = $createdAt ?? new DateTime();
        $this->updatedAt = $updatedAt;
    }

    public static function create(
        int $walletId,
        int $transactionId,
        string $provider,
        string $providerReference
    ): self {
        return new self(
            0,
            $walletId,
            $transactionId,
            $provider,
            $providerReference,
            'PENDING'
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getWalletId(): int
    {
        return $this->walletId;
    }

    public function getTransactionId(): int
    {
        return $this->transactionId;
    }

    public function getProvider(): string
    {
        return $this->provider;
    }

    public function getProviderReference(): string
    {
        return $this->providerReference;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function markSuccess(): void
    {
        $this->status = 'SUCCESS';
        $this->updatedAt = new DateTime();
    }

    public function markFailed(): void
    {
        $this->status = 'FAILED';
        $this->updatedAt = new DateTime();
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }

    public function isSuccess(): bool
    {
        return $this->status === 'SUCCESS';
    }

    public function isFailed(): bool
    {
        return $this->status === 'FAILED';
    }
}

