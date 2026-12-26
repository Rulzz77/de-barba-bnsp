<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('description', 500)->nullable();
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('duration_minutes');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('barbers', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 25)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('barber_id')->constrained()->restrictOnDelete();
            $table->string('booking_code', 20)->unique();
            $table->dateTime('schedule_at');
            $table->unsignedInteger('total_price');
            $table->unsignedSmallInteger('duration_minutes');
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])
                ->default('pending');
            $table->string('notes', 500)->nullable();
            $table->timestamps();
            $table->index(['barber_id', 'schedule_at', 'status'], 'bookings_availability_idx');
            $table->index(['status', 'schedule_at'], 'bookings_report_idx');
        });

        Schema::create('booking_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            // Snapshot harga dan durasi menjaga transaksi lama tidak berubah saat master layanan diedit.
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('duration_minutes');
            $table->timestamps();
            $table->unique(['booking_id', 'service_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('barbers');
        Schema::dropIfExists('services');
    }
};
