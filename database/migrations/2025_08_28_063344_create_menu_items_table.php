<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->string('name', 255); // VARCHAR(255) NOT NULL
            $table->text('description')->nullable(); // TEXT DEFAULT NULL
            $table->decimal('price', 10, 2); // DECIMAL(10,2) NOT NULL
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
