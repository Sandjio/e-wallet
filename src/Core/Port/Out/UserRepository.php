<?php

namespace Emmanuel\EWallet\Core\Port\Out;

use Emmanuel\EWallet\Core\Domain\Entity\User;

interface UserRepository
{
    public function findByEmail(string $email): ?User;
    public function findById(int $userId): ?User;
    public function save(User $user): User;
}

