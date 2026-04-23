<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;
use App\Services\Gateway\PaymentGatewayInterface;
use App\Services\Gateway\StripeGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaymentService
{
    private PaymentGatewayInterface $gateway;

    public function __construct(PaymentGatewayInterface $gateway = null)
    {
        $this->gateway = $gateway ?? new StripeGateway();
    }

    /**
     * Create a payment record.
     */
    public function createPayment(Booking $booking, array $paymentData): Payment
    {
        return DB::transaction(function () use ($booking, $paymentData) {
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount' => $paymentData['amount'] ?? $booking->total_amount,
                'payment_method' => $paymentData['payment_method'],
                'transaction_reference' => $paymentData['transaction_reference'] ?? $this->generateTransactionReference(),
                'status' => 'pending',
                'paid_at' => null,
            ]);

            // Process payment through gateway
            $result = $this->gateway->processPayment([
                'amount' => $payment->amount,
                'payment_method' => $payment->payment_method,
                'currency' => 'usd',
                ...$paymentData,
            ]);

            if ($result['success']) {
                $payment->update([
                    'status' => 'successful',
                    'paid_at' => now(),
                    'gateway_response' => $result['response'] ?? null,
                    'gateway_transaction_id' => $result['transaction_id'] ?? null,
                ]);
            } else {
                $payment->update([
                    'status' => 'failed',
                    'gateway_response' => $result['error'] ?? null,
                ]);
            }

            return $payment;
        });
    }

    /**
     * Refund a payment.
     */
    public function refundPayment(Payment $payment): bool
    {
        if ($payment->status !== 'successful') {
            throw new \InvalidArgumentException('Only successful payments can be refunded');
        }

        try {
            $refundResult = $this->gateway->refundPayment(
                $payment->gateway_transaction_id ?? $payment->transaction_reference,
                $payment->amount
            );

            if ($refundResult['success']) {
                $payment->update([
                    'status' => 'refunded',
                    'refunded_at' => now(),
                    'refund_reference' => $refundResult['refund_id'] ?? null,
                ]);

                Log::info('Payment refunded successfully', [
                    'payment_id' => $payment->id,
                    'amount' => $payment->amount,
                ]);

                return true;
            }

            return false;
        } catch (\Exception $e) {
            Log::error('Refund processing failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Get payment statistics.
     */
    public function getPaymentStats(Carbon $startDate, Carbon $endDate): array
    {
        return [
            'total_revenue' => Payment::whereBetween('paid_at', [$startDate, $endDate])
                ->where('status', 'successful')
                ->sum('amount'),
            'total_transactions' => Payment::whereBetween('paid_at', [$startDate, $endDate])
                ->where('status', 'successful')
                ->count(),
            'failed_transactions' => Payment::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', 'failed')
                ->count(),
            'refunded_amount' => Payment::whereBetween('refunded_at', [$startDate, $endDate])
                ->where('status', 'refunded')
                ->sum('amount'),
            'payment_methods_breakdown' => Payment::whereBetween('paid_at', [$startDate, $endDate])
                ->where('status', 'successful')
                ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('payment_method')
                ->get(),
        ];
    }

    /**
     * Create payment intent for card processing.
     */
    public function createPaymentIntent(float $amount, string $currency = 'usd'): array
    {
        return $this->gateway->createPaymentIntent($amount, $currency);
    }

    /**
     * Confirm payment intent.
     */
    public function confirmPaymentIntent(string $paymentIntentId): array
    {
        return $this->gateway->confirmPaymentIntent($paymentIntentId);
    }

    /**
     * Get supported payment methods.
     */
    public function getSupportedPaymentMethods(): array
    {
        return $this->gateway->getSupportedPaymentMethods();
    }

    /**
     * Generate unique transaction reference.
     */
    private function generateTransactionReference(): string
    {
        return 'PAY-' . strtoupper(Str::random(12)) . '-' . time();
    }
}