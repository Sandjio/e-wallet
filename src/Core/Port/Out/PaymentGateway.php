<?php

namespace Emmanuel\EWallet\Core\Port\Out;

/**
 * Abstraction over any external payment provider (e.g. Orange Money).
 *
 * The wallet domain never calls the provider directly; it only talks to this
 * port so that a fake implementation can be swapped with a real API later.
 */
interface PaymentGateway
{
    /**
     * Request a payment from / to an external wallet.
     *
     * Implementations MUST NOT mutate wallet balances directly. They should
     * simply talk to the external system and return a provider reference plus
     * an initial status (typically PENDING for mobile money).
     *
     * @param string $direction "CREDIT" to top-up wallet, "DEBIT" to pay out.
     * @param float  $amount    Amount of the transaction.
     * @param string $phone     Orange Money account / MSISDN.
     *
     * @return array{
     *     provider_reference: string,
     *     status: string      One of: "PENDING", "SUCCESS", "FAILED"
     * }
     */
    public function requestPayment(string $direction, float $amount, string $phone): array;
}


