<?php

namespace Emmanuel\EWallet\Core\Domain\Entity;

use DateTime;

class User
{
    private int $id;
    private string $email;
    private string $password;
    private string $firstName;
    private string $lastName;
    private string $orangeMoneyNumber;
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function __construct(
        int $id,
        string $email,
        string $password,
        string $firstName,
        string $lastName,
        string $orangeMoneyNumber
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->orangeMoneyNumber = $orangeMoneyNumber;
        $this->createdAt = new DateTime();
        $this->updatedAt = null;
    }

    public function getId(): int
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

    public function getOrangeMoneyNumber(): string
    {
        return $this->orangeMoneyNumber;
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTime
    {
        return $this->updatedAt;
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

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }
}
