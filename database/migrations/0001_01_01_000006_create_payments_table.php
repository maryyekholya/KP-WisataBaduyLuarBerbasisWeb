<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->onDelete('cascade');
            $table->string('payment_code')->unique(); // PAY-XXXXX
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('payment_method')->nullable(); // bca_va, bni_va, gopay, dll
            $table->enum('status', ['pending', 'success', 'failed', 'cancelled', 'expired'])->default('pending');
            $table->json('payment_data')->nullable(); // Raw response dari Midtrans
            $table->string('snap_token')->nullable(); // Midtrans Snap token
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};