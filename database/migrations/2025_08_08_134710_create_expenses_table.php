<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesTable extends Migration
{
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->bigIncrements('id');
            
            // The user who logged the expense (e.g., admin)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('expense_type');  // e.g., Utilities, Supplies, Maintenance
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->timestamp('expense_date')->useCurrent();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('expenses');
    }
}