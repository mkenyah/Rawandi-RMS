<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // Auto-incrementing BIGINT primary key
            $table->foreignId('table_id')->constrained()->onDelete('cascade'); // links to tables table
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // links to users table
            $table->string('customer_name');
            $table->enum('type', ['menu','custom'])->default('menu');
            $table->enum('status', ['pending','served','paid','cancelled'])->default('pending');
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
