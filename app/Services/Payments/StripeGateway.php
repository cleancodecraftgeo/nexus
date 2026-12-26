<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGatewayInterface;
use App\DTOs\Payments\PaymentGatewayResponse;
use App\Models\Payment;
use LogicException;

class StripeGateway implements PaymentGatewayInterface
{

    public function createPayment(
        Payment $payment
    ): PaymentGatewayResponse {
        throw new LogicException(
            'Stripe payment integration has not been implemented yet.'
        );
    }
}
