<?php

namespace App\Contracts\Payments;

use App\DTOs\Payments\PaymentGatewayResponse;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    public function createPayment(
        Payment $payment
    ): PaymentGatewayResponse;
}
