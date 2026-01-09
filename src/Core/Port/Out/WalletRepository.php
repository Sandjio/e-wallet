<?php

namespace Emmanuel\EWallet\Core\Port\Out;
use Emmanuel\EWallet\Core\Domain\Entity\Wallet;

interface WalletRepository
{
    public function getByUserId(int $userId): Wallet;
    public function save(Wallet $wallet): void;
    public function create(int $userId): Wallet;
}
