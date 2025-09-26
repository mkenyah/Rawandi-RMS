<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::table('menu_item_ingredients', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->after('quantity');
        });
    }

    public function down()
    {
        Schema::table('menu_item_ingredients', function (Blueprint $table) {
            $table->dropColumn('cost');
        });
    }
};
