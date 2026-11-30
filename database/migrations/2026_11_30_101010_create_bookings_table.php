<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained('rooms')
                ->cascadeOnDelete();

            $table->string('customer_name');
            $table->unsignedInteger('participants');

            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->unsignedInteger('total_price');
            $table->unsignedInteger('cancellation_penalty')->default(0);

            $table->enum('status', ['confirmed', 'cancelled'])
                ->default('confirmed');

            $table->timestamps();

            $table->index(['room_id', 'booking_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
