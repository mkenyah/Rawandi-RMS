<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop 'name' column
            $table->dropColumn('name');

            // Add new columns
            $table->unsignedBigInteger('role_id')->nullable()->after('id');
            $table->string('full_name', 255)->after('role_id');
            $table->string('username', 100)->unique()->after('full_name');
            $table->string('contact', 20)->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Restore 'name' column
            $table->string('name')->after('id');

            // Remove the added columns
            $table->dropColumn(['role_id', 'full_name', 'username', 'contact']);
        });
    }
};