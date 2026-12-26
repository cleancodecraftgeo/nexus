<?php

namespace Tests\Feature;

use App\DTOs\Payments\PaymentGatewayResponse;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\Payments\StripeGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_payment(): void
    {
        $user = User::factory()->create();

        $order = Order::factory()
            ->for($user)
            ->create([
                'status' => OrderStatus::Pending
            ]);

        $this->mock(StripeGateway::class, function (MockInterface $mock) {
            $mock->shouldReceive('createPayment')
                ->once()
                ->with(Mockery::type(Payment::class))
                ->andReturn(new PaymentGatewayResponse(
                    providerPaymentId: 'pi_test_123',
                    redirectUrl: 'https://example.com/checkout',
                ));
        });

        $response = $this->actingAs($user)
            ->postJson("/api/orders/{$order->id}/payment", [
                'provider' => 'stripe',
            ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'provider' => 'stripe',
            'provider_payment_id' => 'pi_test_123',
            'status' => 'processing',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.payment.status', 'processing')
            ->assertJsonPath('data.payment.amount', $order->total)
            ->assertJsonPath('data.redirect_url', 'https://example.com/checkout')
            ->assertJsonPath('data.client_secret', null);
    }
    #[Test]
    public function unauthenticated_user_cannot_create_payment(): void
    {
        $response = $this->postJson('/api/orders/test-order-id/payment', [
            'provider' => 'stripe',
        ]);

        $response->assertUnauthorized();
    }

    // AAA Pattern: Arrange, Act, Assert.
    // Arrange — şəraiti hazırla.

    // Act — əməliyyatı icra et.

    // Assert — nəticəni yoxla.
}
