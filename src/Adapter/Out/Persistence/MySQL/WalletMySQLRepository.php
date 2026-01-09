<?php

namespace Emmanuel\EWallet\Adapter\Out\Persistence\MySQL;

use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use Emmanuel\EWallet\Core\Domain\Entity\Wallet;
use PDO;

final class WalletMySQLRepository implements WalletRepository
{
    public function __construct(private PDO $pdo) {}
    
    public function getByUserId(int $userId): Wallet
    {
        $stmt = $this->pdo->prepare('SELECT id, user_id, balance FROM wallets WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            throw new \RuntimeException('Wallet not found for user ID: ' . $userId);
        }

        return new Wallet((int) $row['id'], (int) $row['user_id'], (float) $row['balance']);
    }

    public function save(Wallet $wallet): void
    {
        $stmt = $this->pdo->prepare('UPDATE wallets SET balance = ? WHERE user_id = ?');
        $stmt->execute([$wallet->getBalance(), $wallet->getUserId()]);
    }

    public function create(int $userId): Wallet
    {
        $stmt = $this->pdo->prepare('INSERT INTO wallets (user_id, balance) VALUES (?, 0.00)');
        $stmt->execute([$userId]);
        $walletId = (int) $this->pdo->lastInsertId();
        return new Wallet($walletId, $userId, 0.0);
    }
}