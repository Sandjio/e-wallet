<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class User
{
    private string $id;
    private string $email;
    private string $password;
    private string $firstName;
    private string $lastName;
    private float $balance;
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        string $id,
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        float $balance = 0.0
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->balance = $balance;
        $this->createdAt = new DateTime();
        $this->updatedAt = null;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
    }

    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Deposit amount must be positive');
        }
        $this->balance += $amount;
        $this->updatedAt = new DateTime();
    }

    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Withdrawal amount must be positive');
        }
        if ($amount > $this->balance) {
            throw new \InvalidArgumentException('Insufficient balance');
        }
        $this->balance -= $amount;
        $this->updatedAt = new DateTime();
    }

    public function updateEmail(string $email): void
    {
        $this->email = $email;
        $this->updatedAt = new DateTime();
    }

    public function updatePassword(string $password): void
    {
        $this->password = $password;
        $this->updatedAt = new DateTime();
    }
}
