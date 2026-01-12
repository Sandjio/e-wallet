<?php

namespace Emmanuel\EWallet\Core\Application;

use Emmanuel\EWallet\Core\Domain\Entity\Transaction;
use Emmanuel\EWallet\Core\Domain\Entity\PaymentRequest;
use Emmanuel\EWallet\Core\Port\In\WalletUseCase;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;
use Emmanuel\EWallet\Core\Port\Out\PaymentRequestRepository;
use Emmanuel\EWallet\Core\Port\Out\PaymentGateway;
use PDO;

/**
 * WalletService implements ledger-based wallet operations.
 * 
 * Key principles:
 * - Wallet balance is derived from SUCCESS transactions only
 * - Transactions start as PENDING and are confirmed by external providers
 * - No direct balance mutation; all changes flow through transaction confirmations
 * - PaymentGateway abstraction allows swapping fake provider with real API
 */
final class WalletService implements WalletUseCase
{
    public function __construct(
        private WalletRepository $walletRepository,
        private TransactionRepository $transactionRepository,
        private PaymentRequestRepository $paymentRequestRepository,
        private PaymentGateway $paymentGateway,
        private PDO $pdo
    ) {}

    /**
     * Initiate a wallet top-up (credit) via Orange Money.
     * 
     * Flow:
     * 1. Validate input
     * 2. Create PENDING CREDIT transaction
     * 3. Call payment gateway (returns PENDING + provider reference)
     * 4. Store payment request
     * 5. Balance is NOT updated until transaction is confirmed as SUCCESS
     * 
     * @return string Provider reference for tracking/confirmation
     */
    public function credit(int $userId, float $amount, string $orangeMoneyNumber): string
    {
        if (empty($orangeMoneyNumber) || !preg_match('/^[0-9]{9,15}$/', $orangeMoneyNumber)) {
            throw new \InvalidArgumentException('Invalid Orange Money number format');
        }

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be positive');
        }

        $this->pdo->beginTransaction();
        try {
            $wallet = $this->walletRepository->getByUserId($userId);

            // Call payment gateway first (returns PENDING + provider reference)
            $gatewayResponse = $this->paymentGateway->requestPayment('CREDIT', $amount, $orangeMoneyNumber);

            // Create PENDING transaction with provider reference (does NOT affect balance yet)
            $transaction = Transaction::createPending(
                $wallet->getId(),
                'credit',
                $amount,
                $orangeMoneyNumber,
                $gatewayResponse['provider_reference']
            );
            $transactionId = $this->transactionRepository->save($transaction);

            // Store payment request for tracking
            $paymentRequest = PaymentRequest::create(
                $wallet->getId(),
                $transactionId,
                'orange_money',
                $gatewayResponse['provider_reference']
            );
            $this->paymentRequestRepository->save($paymentRequest);

            $this->pdo->commit();
            
            return $gatewayResponse['provider_reference'];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Initiate a payment (debit) via Orange Money.
     * 
     * Flow:
     * 1. Validate input and available balance (from SUCCESS transactions)
     * 2. Create PENDING DEBIT transaction (reserves funds)
     * 3. Call payment gateway
     * 4. Store payment request
     * 5. Balance is NOT updated until transaction is confirmed as SUCCESS
     * 
     * @return string Provider reference for tracking/confirmation
     */
    public function debit(int $userId, float $amount, string $orangeMoneyNumber): string
    {
        if (empty($orangeMoneyNumber) || !preg_match('/^[0-9]{9,15}$/', $orangeMoneyNumber)) {
            throw new \InvalidArgumentException('Invalid Orange Money number format');
        }

        if ($amount <= 0) {
            throw new \InvalidArgumentException('Amount must be positive');
        }

        $this->pdo->beginTransaction();
        try {
            $wallet = $this->walletRepository->getByUserId($userId);

            // Calculate available balance from SUCCESS transactions only
            $availableBalance = $this->transactionRepository->calculateBalance($wallet->getId());

            // Check if we have sufficient balance (including pending debits)
            $pendingDebits = $this->getPendingDebitAmount($wallet->getId());
            $effectiveBalance = $availableBalance - $pendingDebits;

            if ($amount > $effectiveBalance) {
                throw new \InvalidArgumentException('Insufficient balance');
            }

            // Call payment gateway first
            $gatewayResponse = $this->paymentGateway->requestPayment('DEBIT', $amount, $orangeMoneyNumber);

            // Create PENDING transaction with provider reference (reserves funds but doesn't affect balance yet)
            $transaction = Transaction::createPending(
                $wallet->getId(),
                'debit',
                $amount,
                $orangeMoneyNumber,
                $gatewayResponse['provider_reference']
            );
            $transactionId = $this->transactionRepository->save($transaction);

            // Store payment request
            $paymentRequest = PaymentRequest::create(
                $wallet->getId(),
                $transactionId,
                'orange_money',
                $gatewayResponse['provider_reference']
            );
            $this->paymentRequestRepository->save($paymentRequest);

            $this->pdo->commit();
            
            return $gatewayResponse['provider_reference'];
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Confirm a payment transaction (called by webhook or confirmation UI).
     * 
     * This method is idempotent - calling it multiple times with the same
     * provider reference and status will not cause issues.
     */
    public function confirmTransaction(string $providerReference, string $status): void
    {
        if (!in_array($status, ['SUCCESS', 'FAILED'], true)) {
            throw new \InvalidArgumentException('Invalid confirmation status');
        }

        $this->pdo->beginTransaction();
        try {
            $transaction = $this->transactionRepository->findByProviderReference($providerReference);
            
            if (!$transaction) {
                throw new \RuntimeException('Transaction not found for provider reference: ' . $providerReference);
            }

            // Idempotency check: if already in final state, skip
            if ($transaction->getStatus() === 'SUCCESS' || $transaction->getStatus() === 'FAILED') {
                $this->pdo->commit();
                return;
            }

            // Update transaction status
            if ($status === 'SUCCESS') {
                $transaction->markSuccess();
            } else {
                $transaction->markFailed();
            }
            $this->transactionRepository->update($transaction);

            // Update payment request
            $paymentRequest = $this->paymentRequestRepository->findByProviderReference($providerReference);
            if ($paymentRequest) {
                if ($status === 'SUCCESS') {
                    $paymentRequest->markSuccess();
                } else {
                    $paymentRequest->markFailed();
                }
                $this->paymentRequestRepository->update($paymentRequest);
            }

            // Sync wallet balance from transactions
            $this->syncWalletBalance($transaction->getWalletId());

            $this->pdo->commit();
        } catch (\Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Get available balance (SUCCESS transactions only).
     */
    public function getBalance(int $userId): float
    {
        $wallet = $this->walletRepository->getByUserId($userId);
        return $this->transactionRepository->calculateBalance($wallet->getId());
    }

    /**
     * Sync wallet balance from transactions (ledger-based).
     */
    private function syncWalletBalance(int $walletId): void
    {
        $balance = $this->transactionRepository->calculateBalance($walletId);
        
        // Update wallet balance cache
        $stmt = $this->pdo->prepare('UPDATE wallets SET balance = ? WHERE id = ?');
        $stmt->execute([$balance, $walletId]);
    }

    /**
     * Calculate total amount of pending debit transactions (reserved funds).
     */
    private function getPendingDebitAmount(int $walletId): float
    {
        $stmt = $this->pdo->prepare(
            'SELECT COALESCE(SUM(amount), 0) as total
             FROM transactions
             WHERE wallet_id = ? AND type = "debit" AND status = "PENDING"'
        );
        $stmt->execute([$walletId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return (float) ($result['total'] ?? 0.0);
    }
}