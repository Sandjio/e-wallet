<?php

namespace Emmanuel\EWallet\Core\Port\In;

interface WalletUseCase
{
    public function credit(int $userId, float $amount, string $orangeMoneyNumber): void;
    public function debit(int $userId, float $amount, string $orangeMoneyNumber): void;
}