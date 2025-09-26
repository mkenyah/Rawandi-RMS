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
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->foreignId('table_id')->constrained()->onDelete('cascade'); // Foreign key to tables
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // Foreign key to users
            $table->string('customer_name'); // Customer name
            $table->enum('type', ['menu', 'custom'])->default('menu'); // Order type
            $table->enum('status', ['pending', 'served', 'paid', 'cancelled'])->default('pending'); // Status
            $table->decimal('total_price', 10, 2)->default(0.00); // Total price
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
