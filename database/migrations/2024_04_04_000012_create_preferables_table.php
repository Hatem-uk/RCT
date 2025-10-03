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
     Schema::create('preferables', function (Blueprint $table) {
           $table->id();
            $table->string('file')->nullable();
            $table->text('description');
            $table->string('orderNumber')->default('1');
            $table->unsignedBigInteger('user_id')->nullable();

    $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferables');
    }
};
