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

        return new Wallet($row['id'], $row['user_id'], (float) $row['balance']);
    }

    public function save(Wallet $wallet): void
    {
        $stmt = $this->pdo->prepare('UPDATE wallets SET balance = ? WHERE user_id = ?');
        $stmt->execute([$wallet->getBalance(), $wallet->getUserId()]);
    }
}