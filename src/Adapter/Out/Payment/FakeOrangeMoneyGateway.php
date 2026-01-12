<?php

namespace Emmanuel\EWallet\Adapter\Out\Payment;

use Emmanuel\EWallet\Core\Port\Out\PaymentGateway;

/**
 * Fake Orange Money gateway that mimics real mobile money behaviour:
 *
 * - Always returns PENDING on initial request
 * - Generates a unique provider reference
 * - Does NOT modify wallet balances
 *
 * The actual confirmation / failure is simulated via:
 * - A confirmation UI:   /orange-money/confirm.php?ref={provider_reference}
 * - A webhook endpoint:  /webhooks/orange-money.php
 */
final class FakeOrangeMoneyGateway implements PaymentGateway
{
    public function requestPayment(string $direction, float $amount, string $phone): array
    {
        // In a real integration, this is where you would call the Orange Money API.
        // Here we simply simulate creation of a remote payment with PENDING status.

        $providerReference = $this->generateReference($direction, $phone);

        return [
            'provider_reference' => $providerReference,
            'status' => 'PENDING',
        ];
    }

    private function generateReference(string $direction, string $phone): string
    {
        // Simple unique reference: OM-{direction}-{timestamp}-{random}
        return sprintf(
            'OM-%s-%s-%s',
            strtoupper($direction),
            date('YmdHis'),
            bin2hex(random_bytes(4))
        );
    }
}


