<?php

namespace Emmanuel\EWallet\Core\Port\In;

use Emmanuel\EWallet\Core\Domain\Entity\User;

interface UserUseCase
{
    public function register(
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        string $orangeMoneyNumber
    ): User;

    public function login(string $email, string $password): User;
}

