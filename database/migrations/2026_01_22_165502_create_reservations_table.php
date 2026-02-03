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

            /* =========================
             | RELATION
             ========================= */
            $table->foreignId('room_id')
                  ->constrained('rooms')
                  ->cascadeOnDelete();

            /* =========================
             | GUEST INFORMATION
             ========================= */
            $table->string('guest_name');
            $table->string('phone')->nullable();
            $table->string('email');
            $table->text('address');
            $table->string('city');
            $table->string('country');
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);

            /* =========================
             | DOCUMENT INFORMATION
             ========================= */
            $table->enum('document_type', ['ktp', 'passport']);
            $table->string('document_number');

            /* =========================
             | STAY INFORMATION
             ========================= */
            $table->date('check_in');
            $table->date('check_out');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->unsignedTinyInteger('guests');
            $table->unsignedTinyInteger('nights');

            $table->enum('status', [
                'confirmed',
                'cancelled',
                'checked-in',
                'checked-out'
            ])->default('confirmed');

            /* =========================
             | PAYMENT
             ========================= */
            $table->enum('payment_status', [
                'unpaid',
                'paid',
            ])->default('unpaid');

            $table->unsignedBigInteger('total_price');

            /* =========================
             | OTHER
             ========================= */
            $table->text('special_requests')->nullable();
            $table->date('booking_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
