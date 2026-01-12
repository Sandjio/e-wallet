<?php

namespace Emmanuel\EWallet\Adapter\In\Http\Controller;

use Emmanuel\EWallet\Core\Port\In\WalletUseCase;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;

final class WalletController
{
    public function __construct(
        private WalletUseCase $walletUseCase,
        private WalletRepository $walletRepository,
        private TransactionRepository $transactionRepository
    ) {}

    public function credit(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        try {
            $userId = (int) $_SESSION['user_id'];
            $amount = (float) ($_POST['amount'] ?? 0);
            $orangeMoneyNumber = $_POST['orange_money_number'] ?? '';

            if ($amount <= 0) {
                throw new \InvalidArgumentException('Amount must be positive');
            }

            if (empty($orangeMoneyNumber)) {
                throw new \InvalidArgumentException('Orange Money number is required');
            }

            $providerReference = $this->walletUseCase->credit($userId, $amount, $orangeMoneyNumber);

            // Redirect to confirmation page
            header('Location: /orange-money/confirm.php?ref=' . urlencode($providerReference));
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /dashboard');
            exit;
        }
    }

    public function debit(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        try {
            $userId = (int) $_SESSION['user_id'];
            $amount = (float) ($_POST['amount'] ?? 0);
            $orangeMoneyNumber = $_POST['orange_money_number'] ?? '';

            if ($amount <= 0) {
                throw new \InvalidArgumentException('Amount must be positive');
            }

            if (empty($orangeMoneyNumber)) {
                throw new \InvalidArgumentException('Orange Money number is required');
            }

            $providerReference = $this->walletUseCase->debit($userId, $amount, $orangeMoneyNumber);

            // Redirect to confirmation page
            header('Location: /orange-money/confirm.php?ref=' . urlencode($providerReference));
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /dashboard');
            exit;
        }
    }

    public function getWallet(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            return ['error' => 'Unauthorized'];
        }

        $userId = (int) $_SESSION['user_id'];
        $wallet = $this->walletRepository->getByUserId($userId);
        
        // Calculate balance from SUCCESS transactions (ledger-based)
        $balance = $this->walletUseCase->getBalance($userId);
        
        $transactions = $this->transactionRepository->findByWalletId($wallet->getId(), 10);

        return [
            'wallet' => [
                'id' => $wallet->getId(),
                'balance' => $balance,
            ],
            'transactions' => array_map(function ($transaction) {
                return [
                    'id' => $transaction->getId(),
                    'type' => $transaction->getType(),
                    'amount' => $transaction->getAmount(),
                    'orange_money_number' => $transaction->getOrangeMoneyNumber(),
                    'status' => $transaction->getStatus(),
                    'provider_reference' => $transaction->getProviderReference(),
                    'created_at' => $transaction->getCreatedAt()->format('Y-m-d H:i:s'),
                ];
            }, $transactions)
        ];
    }
}