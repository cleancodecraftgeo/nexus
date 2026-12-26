<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('order_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('provider', 50);

            $table->string('provider_payment_id')->nullable();

            $table->string('idempotency_key', 100)
                ->nullable()
                ->unique();

            $table->decimal('amount', 12, 2);

            $table->char('currency_code', 3);

            $table->string('status')->default('pending');

            $table->string('failure_code')->nullable();

            $table->text('failure_message')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('failed_at')->nullable();

            $table->timestamp('cancelled_at')->nullable();

            $table->timestamp('refunded_at')->nullable();

            $table->json('metadata')->nullable();

            $table->unique([
                'provider',
                'provider_payment_id',
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
