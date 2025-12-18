<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->string('registration_number')->unique(); // ID registrasi peserta
            $table->string('phone')->nullable();
            $table->string('organization')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // status registrasi
            $table->enum('payment_status', ['unpaid', 'pending', 'paid'])->default('unpaid'); // status pembayaran
            $table->boolean('attendance')->default(false); // hadir / belum hadir
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peserta');
    }
};
