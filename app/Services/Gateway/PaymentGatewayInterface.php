<?php

namespace App\Services\Gateway;

interface PaymentGatewayInterface
{
    /**
     * Process a payment.
     */
    public function processPayment(array $paymentData): array;

    /**
     * Refund a payment.
     */
    public function refundPayment(string $transactionId, float $amount): array;

    /**
     * Get payment status.
     */
    public function getPaymentStatus(string $transactionId): array;

    /**
     * Create payment intent for card payments.
     */
    public function createPaymentIntent(float $amount, string $currency = 'usd'): array;

    /**
     * Confirm payment intent.
     */
    public function confirmPaymentIntent(string $paymentIntentId): array;

    /**
     * Get supported payment methods.
     */
    public function getSupportedPaymentMethods(): array;
}
