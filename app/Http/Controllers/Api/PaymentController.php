<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentProvider;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function store(StorePaymentRequest $request, string $orderId): JsonResponse
    {
        $userId = $request->user()->id;
        $validated = $request->validated();

        $result = $this->paymentService->createPayment(
            orderId: $orderId,
            userId: $userId,
            provider: PaymentProvider::from($validated['provider']),

        );

        return response()->json([
            'data' => [
                'payment' => [
                    'id' => $result->payment->id,
                    'status' => $result->payment->status->value,
                    'amount' => $result->payment->amount,
                    'currency_code' => $result->payment->currency_code->value,
                ],
                'redirect_url' => $result->redirectUrl,
                'client_secret' => $result->clientSecret,
            ],
        ], 201);
    }
}
