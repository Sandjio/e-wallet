<?php

use Emmanuel\EWallet\Adapter\In\Http\Controller\WalletController;
use Emmanuel\EWallet\Adapter\Out\Persistence\MySQL\WalletMySQLRepository;
use Emmanuel\EWallet\Core\Application\WalletService;

$pdo = new PDO($config['dns'], $config['username'], $config['password']);

$walletRepository = new WalletMySQLRepository($pdo);
$walletService = new WalletService($walletRepository);
$walletController = new WalletController($walletService);