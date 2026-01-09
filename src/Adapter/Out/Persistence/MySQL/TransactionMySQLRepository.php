<?php

namespace Emmanuel\EWallet\Adapter\Out\Persistence\MySQL;

use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;
use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use PDO;

final class TransactionMySQLRepository implements TransactionRepository
{
    public function __construct(private PDO $pdo) {}

    public function save(Transaction $transaction): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO transactions (wallet_id, type, amount, orange_money_number) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $transaction->getWalletId(),
            $transaction->getType(),
            $transaction->getAmount(),
            $transaction->getOrangeMoneyNumber()
        ]);
    }

    public function findByWalletId(int $walletId, int $limit = 10): array
    {
        $stmt = $this->pdo->prepare('SELECT id, wallet_id, type, amount, orange_money_number, created_at FROM transactions WHERE wallet_id = ? ORDER BY created_at DESC LIMIT ?');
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
                $createdAt
            );
        }

        return $transactions;
    }
}

