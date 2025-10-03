<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('general_notifications', function (Blueprint $table) {
            $table->id();
    $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->unsignedBigInteger('order_id');
            $table
                ->enum('status', ['approved', 'disapproved', 'pending'])
                ->default('pending')
                ->nullable();
            $table->text('text');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
