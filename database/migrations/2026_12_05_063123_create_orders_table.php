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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('created_by')->constrained('users');
            $table->enum('order_type', ['dine in', 'take away', 'delivery']);
            $table->foreignId('reservation_id')->nullable()->constrained('reservation');
            $table->string('delivery_address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('phone_number');
            $table->enum('status', ['awaiting_payment', 'pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled', 'expired'])->default('awaiting_payment');
            $table->decimal('total_amount', 15, 3);
            $table->foreignId('cancelled_by')->nullable()->constrained('users');
            $table->string('cancel_reason')->nullable();
            $table->decimal('refund_percentage', 5, 3)->nullable();
            $table->decimal('refund_amount', 15, 3)->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('payment_expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
