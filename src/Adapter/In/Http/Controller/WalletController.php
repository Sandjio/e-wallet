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

            $this->walletUseCase->credit($userId, $amount, $orangeMoneyNumber);

            $_SESSION['success'] = 'Wallet credited successfully';
            header('Location: /dashboard');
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

            $this->walletUseCase->debit($userId, $amount, $orangeMoneyNumber);

            $_SESSION['success'] = 'Wallet debited successfully';
            header('Location: /dashboard');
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
        $transactions = $this->transactionRepository->findByWalletId($wallet->getId(), 10);

        return [
            'wallet' => [
                'id' => $wallet->getId(),
                'balance' => $wallet->getBalance(),
            ],
            'transactions' => array_map(function ($transaction) {
                return [
                    'id' => $transaction->getId(),
                    'type' => $transaction->getType(),
                    'amount' => $transaction->getAmount(),
                    'orange_money_number' => $transaction->getOrangeMoneyNumber(),
                    'created_at' => $transaction->getCreatedAt()->format('Y-m-d H:i:s'),
                ];
            }, $transactions)
        ];
    }
}