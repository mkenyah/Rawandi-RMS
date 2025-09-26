<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->unsignedBigInteger('order_id'); 
            $table->enum('item_type', ['menu', 'drink', 'custom']); // distinguish type
            $table->unsignedBigInteger('item_id'); 
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->timestamps();

            // Foreign key to orders
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            // item_id is polymorphic (menu_items, drinks, custom_items), so no strict FK
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
