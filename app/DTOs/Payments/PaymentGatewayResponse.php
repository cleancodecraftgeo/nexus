<?php

namespace App\DTOs\Payments;

final readonly class PaymentGatewayResponse
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $providerPaymentId,
        public ?string $redirectUrl = null,
        public ?string $clientSecret = null,
    ) {}
}
