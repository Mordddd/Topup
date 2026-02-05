<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->string('user_game_id'); // UID dari user
            $table->string('server')->nullable();
            $table->string('item_name'); // Nama item yang dibeli (e.g., "100 Diamonds")
            $table->integer('amount'); // Jumlah item
            $table->decimal('price', 10, 2);
            $table->string('payment_method'); // e.g., "qris", "gopay", "bca"
            $table->string('payment_category'); // e.g., "qris", "ewallet", "bank"
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'expired'])->default('pending');
            $table->string('qr_code_url')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('customer_email')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
