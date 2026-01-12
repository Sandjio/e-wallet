<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure walletData is set with default structure if not already set
if (!isset($walletData) || !is_array($walletData)) {
    $walletData = [
        'wallet' => ['balance' => 0.00],
        'transactions' => []
    ];
}

// Ensure wallet and transactions keys exist
if (!isset($walletData['wallet'])) {
    $walletData['wallet'] = ['balance' => 0.00];
}
if (!isset($walletData['transactions'])) {
    $walletData['transactions'] = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Wallet</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container dashboard-container">
        <div class="dashboard-header">
            <h1>E-Wallet Dashboard</h1>
            <a href="/logout" class="logout-btn">Logout</a>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <div class="wallet-balance">
            <h3>Wallet Balance</h3>
            <div class="amount" id="walletBalance"><?php echo number_format($walletData['wallet']['balance'] ?? 0.00, 2); ?> FCFA</div>
        </div>

        <div class="actions">
            <div class="action-card">
                <h3>Credit Wallet</h3>
                <p>Add money to your wallet</p>
                <button class="btn" onclick="openCreditModal()">Credit</button>
            </div>

            <div class="action-card">
                <h3>Debit Wallet</h3>
                <p>Withdraw money from your wallet</p>
                <button class="btn btn-secondary" onclick="openDebitModal()">Debit</button>
            </div>
        </div>

        <div class="transactions">
            <h3>Recent Transactions</h3>
            <ul class="transaction-list" id="transactionList">
                <?php if (empty($walletData['transactions'] ?? [])): ?>
                    <li class="transaction-item">No transactions yet</li>
                <?php else: ?>
                    <?php foreach (($walletData['transactions'] ?? []) as $transaction): ?>
                        <li class="transaction-item">
                            <div>
                                <span class="transaction-type <?php echo $transaction['type']; ?>">
                                    <?php echo strtoupper($transaction['type']); ?>
                                </span>
                                <span class="transaction-status status-<?php echo strtolower($transaction['status'] ?? 'pending'); ?>" style="margin-left: 8px; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase; 
                                    background: <?php 
                                        echo match(strtolower($transaction['status'] ?? 'pending')) {
                                            'success' => '#d4edda',
                                            'failed' => '#f8d7da',
                                            default => '#fff3cd'
                                        };
                                    ?>; 
                                    color: <?php 
                                        echo match(strtolower($transaction['status'] ?? 'pending')) {
                                            'success' => '#155724',
                                            'failed' => '#721c24',
                                            default => '#856404'
                                        };
                                    ?>;">
                                    <?php echo $transaction['status'] ?? 'PENDING'; ?>
                                </span>
                                <span style="margin-left: 10px;"><?php echo htmlspecialchars($transaction['orange_money_number'] ?? ''); ?></span>
                                <div style="font-size: 12px; color: #666; margin-top: 5px;">
                                    <?php echo htmlspecialchars($transaction['created_at'] ?? ''); ?>
                                </div>
                                <?php if (!empty($transaction['provider_reference'])): ?>
                                    <div style="font-size: 11px; color: #999; margin-top: 2px;">
                                        Ref: <?php echo htmlspecialchars($transaction['provider_reference']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div style="font-weight: bold; color: <?php echo ($transaction['type'] ?? '') === 'credit' ? '#3c3' : '#c33'; ?>">
                                <?php echo ($transaction['type'] ?? '') === 'credit' ? '+' : '-'; ?>
                                <?php echo number_format($transaction['amount'] ?? 0, 2); ?> FCFA
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!-- Credit Modal -->
    <div id="creditModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCreditModal()">&times;</span>
            <h2>Credit Wallet</h2>
            <form method="POST" action="/credit" id="creditForm">
                <div class="form-group">
                    <label for="credit_amount">Amount (FCFA)</label>
                    <input type="number" id="credit_amount" name="amount" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label for="credit_orange_money">Orange Money Number</label>
                    <input type="text" id="credit_orange_money" name="orange_money_number" 
                           pattern="[0-9]{9,15}" required>
                </div>
                <button type="submit" class="btn">Credit Wallet</button>
            </form>
        </div>
    </div>

    <!-- Debit Modal -->
    <div id="debitModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDebitModal()">&times;</span>
            <h2>Debit Wallet</h2>
            <form method="POST" action="/debit" id="debitForm">
                <div class="form-group">
                    <label for="debit_amount">Amount (FCFA)</label>
                    <input type="number" id="debit_amount" name="amount" step="0.01" min="0.01" required>
                </div>
                <div class="form-group">
                    <label for="debit_orange_money">Orange Money Number</label>
                    <input type="text" id="debit_orange_money" name="orange_money_number" 
                           pattern="[0-9]{9,15}" required>
                </div>
                <button type="submit" class="btn btn-secondary">Debit Wallet</button>
            </form>
        </div>
    </div>

    <script>
        function openCreditModal() {
            document.getElementById('creditModal').style.display = 'flex';
        }

        function closeCreditModal() {
            document.getElementById('creditModal').style.display = 'none';
        }

        function openDebitModal() {
            document.getElementById('debitModal').style.display = 'flex';
        }

        function closeDebitModal() {
            document.getElementById('debitModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const creditModal = document.getElementById('creditModal');
            const debitModal = document.getElementById('debitModal');
            if (event.target === creditModal) {
                closeCreditModal();
            }
            if (event.target === debitModal) {
                closeDebitModal();
            }
        }
    </script>
</body>
</html>

