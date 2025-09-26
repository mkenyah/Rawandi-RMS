<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('table_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['pending', 'served', 'paid', 'cancelled'])->default('pending');
            $table->decimal('total_price', 10, 2)->default(0.00);
            $table->timestamps(); // created_at & updated_at

            // (Optional) add foreign keys if you have related tables
            // $table->foreign('table_id')->references('id')->on('tables')->onDelete('cascade');
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
