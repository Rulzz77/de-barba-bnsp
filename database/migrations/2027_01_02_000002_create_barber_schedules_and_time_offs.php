<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barber_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->boolean('is_day_off')->default(false);
            $table->timestamps();
            $table->unique(['barber_id', 'day_of_week'], 'barber_schedule_day_unique');
        });

        Schema::create('barber_time_offs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('barber_id')->constrained()->cascadeOnDelete();
            $table->date('off_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('reason', 160)->nullable();
            $table->timestamps();
            $table->index(['barber_id', 'off_date'], 'barber_time_off_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_time_offs');
        Schema::dropIfExists('barber_schedules');
    }
};
