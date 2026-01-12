<?php
/**
 * Fake Orange Money Payment Confirmation Page
 * 
 * This simulates the Orange Money confirmation flow where users can
 * approve or reject a pending payment.
 * 
 * URL: /orange-money/confirm.php?ref={provider_reference}
 */

require_once __DIR__ . '/../../src/Bootstrap.php';

use Emmanuel\EWallet\Core\Application\WalletService;
use Emmanuel\EWallet\Core\Port\Out\TransactionRepository;
use Emmanuel\EWallet\Adapter\Out\Persistence\MySQL\TransactionMySQLRepository;

$bootstrap = require __DIR__ . '/../../src/Bootstrap.php';
/** @var WalletService $walletService */
$walletService = $bootstrap['walletService'];
/** @var TransactionRepository $transactionRepository */
$transactionRepository = $bootstrap['transactionRepository'];

// Get provider reference from query string
$providerReference = $_GET['ref'] ?? '';

if (empty($providerReference)) {
    http_response_code(400);
    die('Missing provider reference');
}

// Find transaction by provider reference
$transactionEntity = $transactionRepository->findByProviderReference($providerReference);

if (!$transactionEntity) {
    http_response_code(404);
    die('Transaction not found');
}

// Convert to array for template
$transaction = [
    'id' => $transactionEntity->getId(),
    'wallet_id' => $transactionEntity->getWalletId(),
    'type' => $transactionEntity->getType(),
    'amount' => $transactionEntity->getAmount(),
    'orange_money_number' => $transactionEntity->getOrangeMoneyNumber(),
    'status' => $transactionEntity->getStatus(),
    'provider_reference' => $transactionEntity->getProviderReference(),
    'created_at' => $transactionEntity->getCreatedAt()->format('Y-m-d H:i:s'),
];

if (!$transaction) {
    http_response_code(404);
    die('Transaction not found');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'confirm') {
        try {
            $walletService->confirmTransaction($providerReference, 'SUCCESS');
            session_start();
            $_SESSION['success'] = 'Payment confirmed successfully!';
            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    } elseif ($action === 'reject') {
        try {
            $walletService->confirmTransaction($providerReference, 'FAILED');
            session_start();
            $_SESSION['success'] = 'Payment rejected.';
            header('Location: /dashboard');
            exit;
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
    
    // Redirect to prevent resubmission
    header('Location: ' . $_SERVER['PHP_SELF'] . '?ref=' . urlencode($providerReference) . '&msg=' . urlencode($message ?? '') . '&type=' . urlencode($messageType ?? ''));
    exit;
}

// Get message from query string if redirected
$message = $_GET['msg'] ?? '';
$messageType = $_GET['type'] ?? '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orange Money Payment Confirmation</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        .transaction-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #666;
        }
        .info-value {
            color: #333;
            text-align: right;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        .amount {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        .actions {
            display: flex;
            gap: 15px;
        }
        .btn {
            flex: 1;
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-confirm {
            background: #28a745;
            color: white;
        }
        .btn-confirm:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        .btn-reject {
            background: #dc3545;
            color: white;
        }
        .btn-reject:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        .message {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .message-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🟠 Orange Money Payment</h1>
        
        <?php if ($message): ?>
            <div class="message message-<?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="transaction-info">
            <div class="info-row">
                <span class="info-label">Reference:</span>
                <span class="info-value"><?php echo htmlspecialchars($transaction['provider_reference']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Type:</span>
                <span class="info-value"><?php echo strtoupper($transaction['type']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Amount:</span>
                <span class="info-value amount"><?php echo number_format($transaction['amount'], 2); ?> XOF</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone Number:</span>
                <span class="info-value"><?php echo htmlspecialchars($transaction['orange_money_number']); ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Status:</span>
                <span class="info-value">
                    <span class="status-badge status-<?php echo strtolower($transaction['status']); ?>">
                        <?php echo $transaction['status']; ?>
                    </span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Date:</span>
                <span class="info-value"><?php echo htmlspecialchars($transaction['created_at']); ?></span>
            </div>
        </div>
        
        <?php if ($transaction['status'] === 'PENDING'): ?>
            <form method="POST" class="actions">
                <button type="submit" name="action" value="confirm" class="btn btn-confirm">
                    ✓ Confirm Payment
                </button>
                <button type="submit" name="action" value="reject" class="btn btn-reject">
                    ✗ Reject Payment
                </button>
            </form>
        <?php else: ?>
            <div class="message">
                This payment has already been <?php echo strtolower($transaction['status']); ?>.
            </div>
        <?php endif; ?>
        
        <a href="/dashboard" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html>

