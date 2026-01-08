<?php

namespace Emmanuel\EWallet\Adapter\In\Http\Controller;

use Emmanuel\EWallet\Core\Port\In\WalletUseCase;

final class WalletController
{
    public function __construct(private  WalletUseCase $walletUseCase) {}

    public function credit(): void
    {
        $userId = (int) $_POST['user_id'];
        $amount = (float) $_POST['amount'];

        $this->walletUseCase->credit($userId, $amount);

        header('Location: /wallet');
    }
}