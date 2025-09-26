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

            // Foreign key to orders
            $table->unsignedBigInteger('order_id');

            // Item type: menu, drink, or custom
            $table->enum('item_type', ['menu', 'drink', 'custom']);

            // Polymorphic-ish reference: can point to menu_items.id or drinks.id
            $table->unsignedBigInteger('item_id')->nullable();

            // Custom item fields
            $table->string('custom_name', 255)->nullable();
            $table->text('description')->nullable();

            // Order details
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')
                  ->references('id')
                  ->on('orders')
                  ->onDelete('cascade');

            // Indexes for quick lookups
            $table->index('item_type');
            $table->index('item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
