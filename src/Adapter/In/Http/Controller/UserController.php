<?php

namespace Emmanuel\EWallet\Adapter\In\Http\Controller;

use Emmanuel\EWallet\Core\Port\In\UserUseCase;

final class UserController
{
    public function __construct(private UserUseCase $userUseCase) {}

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        try {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $orangeMoneyNumber = $_POST['orange_money_number'] ?? '';

            if (empty($email) || empty($password) || empty($firstName) || empty($lastName) || empty($orangeMoneyNumber)) {
                throw new \InvalidArgumentException('All fields are required');
            }

            $user = $this->userUseCase->register($email, $password, $firstName, $lastName, $orangeMoneyNumber);

            // Start session and set user data
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_email'] = $user->getEmail();
            $_SESSION['user_name'] = $user->getFullName();

            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['error'] = $e->getMessage();
            header('Location: /register');
            exit;
        }
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        try {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                throw new \InvalidArgumentException('Email and password are required');
            }

            $user = $this->userUseCase->login($email, $password);

            // Start session and set user data
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_email'] = $user->getEmail();
            $_SESSION['user_name'] = $user->getFullName();

            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['error'] = $e->getMessage();
            header('Location: /login');
            exit;
        }
    }

    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: /login');
        exit;
    }
}

