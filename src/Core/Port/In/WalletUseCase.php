<?php

namespace Emmanuel\EWallet\Core\Port\In;

interface WalletUseCase
{
    /**
     * Initiate a wallet top-up (credit) via Orange Money.
     * Returns the provider reference for tracking/confirmation.
     * 
     * @return string Provider reference for the initiated payment
     */
    public function credit(int $userId, float $amount, string $orangeMoneyNumber): string;
    
    /**
     * Initiate a payment (debit) via Orange Money.
     * Returns the provider reference for tracking/confirmation.
     * 
     * @return string Provider reference for the initiated payment
     */
    public function debit(int $userId, float $amount, string $orangeMoneyNumber): string;
    
    /**
     * Get wallet balance (calculated from SUCCESS transactions only).
     */
    public function getBalance(int $userId): float;
}