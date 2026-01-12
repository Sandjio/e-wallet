<?php

namespace Emmanuel\EWallet\Adapter\Out\Persistence\MySQL;

use Emmanuel\EWallet\Core\Port\Out\PaymentRequestRepository;
use Emmanuel\EWallet\Core\Domain\Entity\PaymentRequest;
use PDO;

final class PaymentRequestMySQLRepository implements PaymentRequestRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(PaymentRequest $paymentRequest): int
    {
        if ($paymentRequest->getId() === 0) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO payment_requests (wallet_id, transaction_id, provider, provider_reference, status)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $paymentRequest->getWalletId(),
                $paymentRequest->getTransactionId(),
                $paymentRequest->getProvider(),
                $paymentRequest->getProviderReference(),
                $paymentRequest->getStatus(),
            ]);
            return (int) $this->pdo->lastInsertId();
        } else {
            $this->update($paymentRequest);
            return $paymentRequest->getId();
        }
    }

    public function update(PaymentRequest $paymentRequest): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE payment_requests 
             SET status = ?, updated_at = CURRENT_TIMESTAMP
             WHERE id = ?'
        );
        $stmt->execute([
            $paymentRequest->getStatus(),
            $paymentRequest->getId(),
        ]);
    }

    public function findByProviderReference(string $providerReference): ?PaymentRequest
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, wallet_id, transaction_id, provider, provider_reference, status, created_at, updated_at
             FROM payment_requests
             WHERE provider_reference = ?
             LIMIT 1'
        );
        $stmt->execute([$providerReference]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $createdAt = $row['created_at'] ? new \DateTime($row['created_at']) : null;
        $updatedAt = $row['updated_at'] ? new \DateTime($row['updated_at']) : null;

        return new PaymentRequest(
            (int) $row['id'],
            (int) $row['wallet_id'],
            (int) $row['transaction_id'],
            $row['provider'],
            $row['provider_reference'],
            $row['status'],
            $createdAt,
            $updatedAt
        );
    }
}

