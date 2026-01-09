<?php

namespace Emmanuel\EWallet\Core\Port\Out;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;

interface TransactionRepository
{
    public function save(Transaction $transaction): void;
    public function findByWalletId(int $walletId, int $limit = 10): array;
}

