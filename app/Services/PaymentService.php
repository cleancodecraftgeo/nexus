<?php

namespace App\Services;

use App\DTOs\Payments\PaymentCreationResult;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Enums\OrderStatus;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Services\Payments\PaymentGatewayManager;
use DomainException;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private PaymentGatewayManager $gatewayManager,
        private OrderRepositoryInterface $orderRepository,
    ) {}

    public function createPayment(
        string $orderId,
        int $userId,
        PaymentProvider $provider,
    ): PaymentCreationResult {

        $order = $this->orderRepository->findById($orderId);

        throw_if(! $order, ModelNotFoundException::class, 'Order not found');

        if ($order->user_id !== $userId) {
            throw new AuthorizationException(
                'You are not allowed to pay for this order'
            );
        }

        if (
            $order->status !== OrderStatus::Pending &&
            $order->status !== OrderStatus::Confirmed
        ) {
            throw new DomainException('You cant pay for this order');
        }

        if ($order->payments()
            ->where('status', PaymentStatus::Paid->value)
            ->exists()
        ) {
            throw new DomainException('This order has already been paid');
        }

        $payment = $order->payments()->create([
            'provider' => $provider->value,
            'idempotency_key' => Str::uuid()->toString(),
            'amount' => $order->total,
            'currency_code' => $order->currency_code,
            'status' => PaymentStatus::Pending,
        ]);

        $gateway = $this->gatewayManager->driver($provider);

        try {
            $response = $gateway->createPayment($payment);

            $payment->update([
                'provider_payment_id' => $response->providerPaymentId,
                'status' => PaymentStatus::Processing,
            ]);

            return new PaymentCreationResult(
                payment: $payment,
                redirectUrl: $response->redirectUrl,
                clientSecret: $response->clientSecret
            );
        } catch (\Throwable $exception) {
            $payment->update([
                'status' => PaymentStatus::Failed,
                'failure_message' => 'Payment initialization failed.',
                'failed_at' => now(),
            ]);

            throw $exception;
        }
    }
}
