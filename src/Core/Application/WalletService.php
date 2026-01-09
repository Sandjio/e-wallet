<?php

namespace Emmanuel\EWallet\Core\Application;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use Emmanuel\EWallet\Core\Port\In\WalletUseCase;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;

final class WalletService implements WalletUseCase
{
    public function __construct(
        private WalletRepository $walletRepository,
        private TransactionRepository $transactionRepository
    ) {}

    public function credit(int $userId, float $amount, string $orangeMoneyNumber): void
    {
        if (empty($orangeMoneyNumber) || !preg_match('/^[0-9]{9,15}$/', $orangeMoneyNumber)) {
            throw new \InvalidArgumentException('Invalid Orange Money number format');
        }

        $wallet = $this->walletRepository->getByUserId($userId);
        $wallet->credit($amount);
        $this->walletRepository->save($wallet);

        // Create transaction record
        $transaction = Transaction::create($wallet->getId(), 'credit', $amount, $orangeMoneyNumber);
        $this->transactionRepository->save($transaction);
    }

    public function debit(int $userId, float $amount, string $orangeMoneyNumber): void
    {
        if (empty($orangeMoneyNumber) || !preg_match('/^[0-9]{9,15}$/', $orangeMoneyNumber)) {
            throw new \InvalidArgumentException('Invalid Orange Money number format');
        }

        $wallet = $this->walletRepository->getByUserId($userId);
        $wallet->debit($amount);
        $this->walletRepository->save($wallet);

        // Create transaction record
        $transaction = Transaction::create($wallet->getId(), 'debit', $amount, $orangeMoneyNumber);
        $this->transactionRepository->save($transaction);
    }
}