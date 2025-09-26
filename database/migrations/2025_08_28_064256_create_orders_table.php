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

            // Foreign keys
            $table->unsignedBigInteger('table_id'); 
            $table->unsignedBigInteger('user_id'); 

            // Order details
            $table->string('customer_name', 255);
            $table->enum('type', ['menu', 'custom'])->default('menu');
            $table->enum('status', ['pending','served','paid','cancelled'])->default('pending');
            $table->decimal('total_price', 10, 2)->default(0.00);

            // Timestamps
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('table_id')
                  ->references('id')
                  ->on('tables')
                  ->onDelete('restrict');

            // If you want a user foreign key constraint too:
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
