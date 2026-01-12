<?php

namespace Emmanuel\EWallet\Core\Port\Out;

use Emmanuel\EWallet\Core\Domain\Entity\PaymentRequest;

interface PaymentRequestRepository
{
    /**
     * Save a payment request and return its ID.
     * 
     * @param PaymentRequest $paymentRequest
     * @return int The inserted/updated payment request ID
     */
    public function save(PaymentRequest $paymentRequest): int;
    public function update(PaymentRequest $paymentRequest): void;
    public function findByProviderReference(string $providerReference): ?PaymentRequest;
}

