<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('showtime_id')->constrained()->onDelete('cascade');
            $table->integer('seat_number');
            $table->decimal('total_price', 8, 2);
            $table->string('payment_proof')->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->enum('ticket_status', ['active', 'used', 'cancelled'])->default('active');
            $table->timestamps();
            
        });
    }

    public function down()
    {
        Schema::dropIfExists('tickets');
    }
};