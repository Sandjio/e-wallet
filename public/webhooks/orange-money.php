<?php
/**
 * Fake Orange Money Webhook Endpoint
 * 
 * This simulates webhook callbacks from Orange Money API.
 * In production, Orange Money would POST to this endpoint with payment status updates.
 * 
 * URL: /webhooks/orange-money.php
 * 
 * Expected POST data:
 * {
 *     "provider_reference": "OM-CREDIT-20240101120000-abc123",
 *     "status": "SUCCESS" | "FAILED",
 *     "signature": "..." (optional, for verification)
 * }
 */

require_once __DIR__ . '/../../src/Bootstrap.php';

use Emmanuel\EWallet\Core\Application\WalletService;

header('Content-Type: application/json');

$bootstrap = require __DIR__ . '/../../src/Bootstrap.php';
/** @var WalletService $walletService */
$walletService = $bootstrap['walletService'];

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Method not allowed',
        'message' => 'This endpoint only accepts POST requests'
    ]);
    exit;
}

// Get JSON payload
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Fallback to form data if JSON parsing fails
if (json_last_error() !== JSON_ERROR_NONE) {
    $data = $_POST;
}

// Validate required fields
$providerReference = $data['provider_reference'] ?? '';
$status = $data['status'] ?? '';

if (empty($providerReference)) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Missing provider_reference',
        'message' => 'provider_reference is required'
    ]);
    exit;
}

if (empty($status)) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Missing status',
        'message' => 'status is required (SUCCESS or FAILED)'
    ]);
    exit;
}

if (!in_array($status, ['SUCCESS', 'FAILED'], true)) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Invalid status',
        'message' => 'status must be SUCCESS or FAILED'
    ]);
    exit;
}

// In production, verify webhook signature here
// $signature = $data['signature'] ?? '';
// if (!verifyWebhookSignature($input, $signature)) {
//     http_response_code(401);
//     echo json_encode(['error' => 'Invalid signature']);
//     exit;
// }

try {
    // Confirm transaction (idempotent operation)
    $walletService->confirmTransaction($providerReference, $status);
    
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Transaction status updated',
        'provider_reference' => $providerReference,
        'status' => $status
    ]);
} catch (\RuntimeException $e) {
    // Transaction not found
    http_response_code(404);
    echo json_encode([
        'error' => 'Transaction not found',
        'message' => $e->getMessage(),
        'provider_reference' => $providerReference
    ]);
} catch (\Exception $e) {
    // Other errors
    http_response_code(500);
    echo json_encode([
        'error' => 'Internal server error',
        'message' => $e->getMessage()
    ]);
    
    // Log error (in production, use proper logging)
    error_log('Orange Money webhook error: ' . $e->getMessage());
}

/**
 * Verify webhook signature (placeholder for production implementation).
 * 
 * In production, Orange Money would provide a signature in the webhook payload.
 * You would verify it using their public key or shared secret.
 * 
 * @param string $payload Raw request body
 * @param string $signature Signature from webhook
 * @return bool
 */
function verifyWebhookSignature(string $payload, string $signature): bool
{
    // TODO: Implement actual signature verification
    // Example:
    // $expectedSignature = hash_hmac('sha256', $payload, $secretKey);
    // return hash_equals($expectedSignature, $signature);
    
    // For fake implementation, accept all signatures
    return true;
}

