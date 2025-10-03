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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('user_status')->default('pending');
            $table->boolean('agreed_terms')->default(false);
        });
        Schema::table('houses', function (Blueprint $table) {
            $table->string('user_status')->default('pending');
            $table->boolean('agreed_terms')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('user_status');
            $table->dropColumn('agreed_terms');
        });
    }
};
