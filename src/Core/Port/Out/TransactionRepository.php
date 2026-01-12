<?php

namespace Emmanuel\EWallet\Core\Port\Out;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;

interface TransactionRepository
{
    /**
     * Save a transaction and return its ID.
     * 
     * @param Transaction $transaction
     * @return int The inserted/updated transaction ID
     */
    public function save(Transaction $transaction): int;
    public function update(Transaction $transaction): void;
    public function findByWalletId(int $walletId, int $limit = 10): array;
    public function findByProviderReference(string $providerReference): ?Transaction;
    /**
     * Calculate wallet balance from SUCCESS transactions only (ledger-based).
     * 
     * @param int $walletId
     * @return float Balance derived from successful credit/debit transactions
     */
    public function calculateBalance(int $walletId): float;
}

