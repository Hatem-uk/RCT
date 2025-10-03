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
        Schema::create('oper_user_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
             // Foreign key to users table

             $table->string('opportunity_id');
             $table->string('user_name');
             $table->string('card_number');
            $table->string('card_date');
            $table->string('phone');
            $table->string('image')->nullable(); // Path for uploaded image
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oper_user_details');
    }
};
