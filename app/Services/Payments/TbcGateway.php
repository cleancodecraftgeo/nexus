<?php

namespace App\Services\Payments;

use App\Contracts\Payments\PaymentGatewayInterface;
use App\DTOs\Payments\PaymentGatewayResponse;
use App\Models\Payment;
use LogicException;

class TbcGateway implements PaymentGatewayInterface
{

    public function createPayment(
        Payment $payment
    ): PaymentGatewayResponse {
        throw new LogicException(
            'Tbc payment integration has not been implemented yet.'
        );
    }
}
