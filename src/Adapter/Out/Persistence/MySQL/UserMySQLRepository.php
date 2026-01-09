<?php

namespace Emmanuel\EWallet\Adapter\Out\Persistence\MySQL;

use Emmanuel\EWallet\Core\Port\Out\UserRepository;
use Emmanuel\EWallet\Core\Domain\Entity\User;
use PDO;

final class UserMySQLRepository implements UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT id, email, password, first_name, last_name, orange_money_number, created_at, updated_at FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToUser($row);
    }

    public function findById(int $userId): ?User
    {
        $stmt = $this->pdo->prepare('SELECT id, email, password, first_name, last_name, orange_money_number, created_at, updated_at FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToUser($row);
    }

    public function save(User $user): User
    {
        if ($user->getId() === 0) {
            // Insert new user
            $stmt = $this->pdo->prepare('INSERT INTO users (email, password, first_name, last_name, orange_money_number) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                $user->getEmail(),
                $user->getPassword(),
                $user->getFirstName(),
                $user->getLastName(),
                $user->getOrangeMoneyNumber()
            ]);
            $userId = (int) $this->pdo->lastInsertId();
            
            // Return new user with ID
            return new User(
                $userId,
                $user->getEmail(),
                $user->getPassword(),
                $user->getFirstName(),
                $user->getLastName(),
                $user->getOrangeMoneyNumber()
            );
        } else {
            // Update existing user
            $stmt = $this->pdo->prepare('UPDATE users SET email = ?, password = ?, first_name = ?, last_name = ?, orange_money_number = ? WHERE id = ?');
            $stmt->execute([
                $user->getEmail(),
                $user->getPassword(),
                $user->getFirstName(),
                $user->getLastName(),
                $user->getOrangeMoneyNumber(),
                $user->getId()
            ]);
            return $user;
        }
    }

    private function mapRowToUser(array $row): User
    {
        $user = new User(
            (int) $row['id'],
            $row['email'],
            $row['password'],
            $row['first_name'],
            $row['last_name'],
            $row['orange_money_number']
        );

        return $user;
    }
}

