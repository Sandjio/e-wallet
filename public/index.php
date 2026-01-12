<?php

session_start();

$bootstrap = require __DIR__ . '/../src/Bootstrap.php';
$userController = $bootstrap['userController'];
$walletController = $bootstrap['walletController'];

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove leading slash and get the route
$requestUri = ltrim($requestUri, '/');

// Route handling
switch ($requestUri) {
    case '':
    case '/':
        // Redirect to login if not authenticated, otherwise dashboard
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        } else {
            header('Location: /login');
            exit;
        }
        break;

    case 'register':
        if ($requestMethod === 'GET') {
            require __DIR__ . '/register.php';
        } elseif ($requestMethod === 'POST') {
            $userController->register();
        }
        break;

    case 'login':
        if ($requestMethod === 'GET') {
            require __DIR__ . '/login.php';
        } elseif ($requestMethod === 'POST') {
            $userController->login();
        }
        break;

    case 'logout':
        $userController->logout();
        break;

    case 'dashboard':
        // Check authentication
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        // Get wallet data
        $walletData = $walletController->getWallet();
        if (isset($walletData['error'])) {
            $_SESSION['error'] = $walletData['error'];
            header('Location: /login');
            exit;
        }

        // Ensure walletData has the expected structure
        if (!isset($walletData) || !is_array($walletData)) {
            $_SESSION['error'] = 'Unable to load wallet data';
            $walletData = [
                'wallet' => ['balance' => 0.00],
                'transactions' => []
            ];
        }

        require __DIR__ . '/dashboard.php';
        break;

    case 'credit':
        if ($requestMethod === 'POST') {
            $walletController->credit();
        } else {
            header('Location: /dashboard');
            exit;
        }
        break;

    case 'debit':
        if ($requestMethod === 'POST') {
            $walletController->debit();
        } else {
            header('Location: /dashboard');
            exit;
        }
        break;

    case 'orange-money/confirm.php':
        require __DIR__ . '/orange-money/confirm.php';
        break;

    default:
        // Handle static files (CSS, JS, images)
        if (preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|svg)$/', $requestUri)) {
            $filePath = __DIR__ . '/' . $requestUri;
            if (file_exists($filePath)) {
                $mimeTypes = [
                    'css' => 'text/css',
                    'js' => 'application/javascript',
                    'png' => 'image/png',
                    'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'gif' => 'image/gif',
                    'ico' => 'image/x-icon',
                    'svg' => 'image/svg+xml',
                ];
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                header('Content-Type: ' . ($mimeTypes[$ext] ?? 'application/octet-stream'));
                readfile($filePath);
                exit;
            }
        }
        http_response_code(404);
        echo '404 - Page not found';
        break;
}

