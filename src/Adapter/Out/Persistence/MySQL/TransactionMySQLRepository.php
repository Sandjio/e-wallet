<?php

namespace Emmanuel\EWallet\Adapter\Out\Persistence\MySQL;

use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;
use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use PDO;

final class TransactionMySQLRepository implements TransactionRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(Transaction $transaction): int
    {
        if ($transaction->getId() === 0) {
            // Insert new transaction
            $stmt = $this->pdo->prepare(
                'INSERT INTO transactions (wallet_id, type, amount, orange_money_number, status, provider_reference)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $transaction->getWalletId(),
                $transaction->getType(),
                $transaction->getAmount(),
                $transaction->getOrangeMoneyNumber(),
                $transaction->getStatus(),
                $transaction->getProviderReference(),
            ]);
            return (int) $this->pdo->lastInsertId();
        } else {
            // Update existing transaction
            $this->update($transaction);
            return $transaction->getId();
        }
    }

    public function update(Transaction $transaction): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE transactions 
             SET status = ?, provider_reference = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $transaction->getStatus(),
            $transaction->getProviderReference(),
            $transaction->getId(),
        ]);
    }

    public function findByWalletId(int $walletId, int $limit = 10): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, wallet_id, type, amount, orange_money_number, status, provider_reference, created_at
             FROM transactions
             WHERE wallet_id = ?
             ORDER BY created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $walletId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $transactions = [];
        foreach ($rows as $row) {
            $createdAt = $row['created_at'] ? new \DateTime($row['created_at']) : null;
            $transactions[] = new Transaction(
                (int) $row['id'],
                (int) $row['wallet_id'],
                $row['type'],
                (float) $row['amount'],
                $row['orange_money_number'] ?? '',
                $row['status'] ?? 'PENDING',
                $row['provider_reference'] ?? null,
                $createdAt
            );
        }

        return $transactions;
    }

    public function findByProviderReference(string $providerReference): ?Transaction
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, wallet_id, type, amount, orange_money_number, status, provider_reference, created_at
             FROM transactions
             WHERE provider_reference = ?
             LIMIT 1'
        );
        $stmt->execute([$providerReference]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $createdAt = $row['created_at'] ? new \DateTime($row['created_at']) : null;

        return new Transaction(
            (int) $row['id'],
            (int) $row['wallet_id'],
            $row['type'],
            (float) $row['amount'],
            $row['orange_money_number'] ?? '',
            $row['status'] ?? 'PENDING',
            $row['provider_reference'] ?? null,
            $createdAt
        );
    }

    public function calculateBalance(int $walletId): float
    {
        $stmt = $this->pdo->prepare(
            'SELECT 
                COALESCE(SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END), 0) as balance
             FROM transactions
             WHERE wallet_id = ? AND status = "SUCCESS"'
        );
        $stmt->execute([$walletId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return (float) ($result['balance'] ?? 0.0);
    }
}

