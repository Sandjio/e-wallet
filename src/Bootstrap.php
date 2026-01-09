<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Emmanuel\EWallet\Adapter\In\Http\Controller\UserController;
use Emmanuel\EWallet\Adapter\In\Http\Controller\WalletController;
use Emmanuel\EWallet\Adapter\Out\Persistence\MySQL\UserMySQLRepository;
use Emmanuel\EWallet\Adapter\Out\Persistence\MySQL\WalletMySQLRepository;
use Emmanuel\EWallet\Adapter\Out\Persistence\MySQL\TransactionMySQLRepository;
use Emmanuel\EWallet\Core\Application\UserService;
use Emmanuel\EWallet\Core\Application\WalletService;

$config = require __DIR__ . '/../config/database.php';

try {
    $pdo = new PDO($config['dns'], $config['username'], $config['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Repositories
$userRepository = new UserMySQLRepository($pdo);
$walletRepository = new WalletMySQLRepository($pdo);
$transactionRepository = new TransactionMySQLRepository($pdo);

// Services
$userService = new UserService($userRepository, $walletRepository);
$walletService = new WalletService($walletRepository, $transactionRepository);

// Controllers
$userController = new UserController($userService);
$walletController = new WalletController($walletService, $walletRepository, $transactionRepository);

return [
    'userController' => $userController,
    'walletController' => $walletController,
];

