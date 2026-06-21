<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // KP-2024-XXXXX
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained()->onDelete('cascade');
            $table->integer('num_persons');
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email');
            $table->string('institution')->nullable(); // Sekolah/Universitas/Instansi
            $table->text('special_request')->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->enum('status', [
                'pending',      // Menunggu pembayaran
                'paid',         // Sudah bayar, menunggu konfirmasi admin
                'confirmed',    // Dikonfirmasi admin
                'checked_in',   // Sudah check-in
                'completed',    // Selesai
                'cancelled',    // Dibatalkan
                'expired'       // Pembayaran expired
            ])->default('pending');
            $table->string('qr_code_path')->nullable();
            $table->timestamp('expires_at')->nullable(); // Batas waktu bayar
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};