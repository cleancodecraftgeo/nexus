<?php

namespace App\DTOs\Payments;

use App\Models\Payment;

final readonly class PaymentCreationResult
{
    public function __construct(
        public Payment $payment,
        public ?string $redirectUrl = null,
        public ?string $clientSecret = null,
    ) {}

    public function requiresRedirect(): bool
    {
        return $this->redirectUrl !== null;
    }

    public function requiresClientConfirmation(): bool
    {
        return $this->clientSecret !== null;
    }
}
