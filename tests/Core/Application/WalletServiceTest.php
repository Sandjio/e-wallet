<?php

namespace Emmanuel\EWallet\Tests\Core\Application;

use Emmanuel\EWallet\Core\Application\WalletService;
use Emmanuel\EWallet\Core\Domain\Entity\Wallet;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;
use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;
use PHPUnit\Framework\TestCase;

class WalletServiceTest extends TestCase
{

    public function testCreditSuccess(): void
    {
        $walletRepository = $this->createMock(WalletRepository::class);
        $transactionRepository = $this->createMock(TransactionRepository::class);
        $walletService = new WalletService($walletRepository, $transactionRepository);

        $wallet = new Wallet(1, 1, 100.0);

        $walletRepository
            ->expects($this->once())
            ->method('getByUserId')
            ->with(1)
            ->willReturn($wallet);

        $walletRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($w) {
                return $w->getBalance() === 150.0;
            }));

        $transactionRepository
            ->expects($this->once())
            ->method('save');

        $walletService->credit(1, 50.0, '237123456789');
    }

    public function testCreditWithInvalidOrangeMoneyNumber(): void
    {
        $walletRepository = $this->createStub(WalletRepository::class);
        $transactionRepository = $this->createStub(TransactionRepository::class);
        $walletService = new WalletService($walletRepository, $transactionRepository);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid Orange Money number format');

        $walletService->credit(1, 50.0, 'invalid');
    }

    public function testDebitSuccess(): void
    {
        $walletRepository = $this->createMock(WalletRepository::class);
        $transactionRepository = $this->createMock(TransactionRepository::class);
        $walletService = new WalletService($walletRepository, $transactionRepository);

        $wallet = new Wallet(1, 1, 100.0);

        $walletRepository
            ->expects($this->once())
            ->method('getByUserId')
            ->with(1)
            ->willReturn($wallet);

        $walletRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->callback(function ($w) {
                return $w->getBalance() === 50.0;
            }));

        $transactionRepository
            ->expects($this->once())
            ->method('save');

        $walletService->debit(1, 50.0, '237123456789');
    }

    public function testDebitWithInsufficientBalance(): void
    {
        $walletRepository = $this->createMock(WalletRepository::class);
        $transactionRepository = $this->createStub(TransactionRepository::class);
        $walletService = new WalletService($walletRepository, $transactionRepository);

        $wallet = new Wallet(1, 1, 50.0);

        $walletRepository
            ->expects($this->once())
            ->method('getByUserId')
            ->with(1)
            ->willReturn($wallet);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Insufficient balance');

        $walletService->debit(1, 100.0, '237123456789');
    }
}

