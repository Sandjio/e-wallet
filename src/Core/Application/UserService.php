<?php

namespace Emmanuel\EWallet\Core\Application;

use Emmanuel\EWallet\Core\Domain\Entity\User;
use Emmanuel\EWallet\Core\Port\In\UserUseCase;
use Emmanuel\EWallet\Core\Port\Out\UserRepository;
use Emmanuel\EWallet\Core\Port\Out\WalletRepository;

final class UserService implements UserUseCase
{
    public function __construct(
        private UserRepository $userRepository,
        private WalletRepository $walletRepository
    ) {}

    public function register(
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        string $orangeMoneyNumber
    ): User {
        // Check if user already exists
        $existingUser = $this->userRepository->findByEmail($email);
        if ($existingUser !== null) {
            throw new \InvalidArgumentException('User with this email already exists');
        }

        // Validate Orange Money number format (basic validation)
        if (empty($orangeMoneyNumber) || !preg_match('/^[0-9]{9,15}$/', $orangeMoneyNumber)) {
            throw new \InvalidArgumentException('Invalid Orange Money number format');
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Create user
        $user = new User(0, $email, $hashedPassword, $firstName, $lastName, $orangeMoneyNumber);
        $user = $this->userRepository->save($user);

        // Create wallet for user
        $this->walletRepository->create($user->getId());

        return $user;
    }

    public function login(string $email, string $password): User
    {
        $user = $this->userRepository->findByEmail($email);
        if ($user === null) {
            throw new \InvalidArgumentException('Invalid email or password');
        }

        if (!$user->verifyPassword($password)) {
            throw new \InvalidArgumentException('Invalid email or password');
        }

        return $user;
    }
}

