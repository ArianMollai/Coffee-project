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
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->morphs('payable');
            $table->decimal('amount', 15, 3);
            $table->enum('method', ['wallet', 'gateway']);
            $table->enum('status', ['pending', 'verified', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('gateway')->nullable();
            $table->string('authority')->nullable();
            $table->string('reference_id')->nullable();
            $table->foreignId('wallet_transaction_id')->nullable()->unique()->constrained('wallet_transactions')->restrictOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['gateway', 'authority']);
            $table->unique(['gateway', 'reference_id']);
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
