<?php

namespace Emmanuel\EWallet\Core\Application;

use Emmanuel\EWallet\Core\Port\In\WalletUseCase;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;

final class WalletService implements WalletUseCase
{
    public function __construct(private WalletRepository $walletRepository) {}

    public function credit(int $userId, float $amount): void
    {
        $wallet = $this->walletRepository->getByUserId($userId);
        $wallet->credit($amount);
        $this->walletRepository->save($wallet);
    }

    public function debit(int $userId, float $amount): void
    {
        $wallet = $this->walletRepository->getByUserId($userId);
        $wallet->debit($amount);
        $this->walletRepository->save($wallet);
    }
}