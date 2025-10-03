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
        Schema::create('schemas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('type')->default('schemas')->nullable();
            $table->string('identity')->nullable();
            $table->string('identity_number')->nullable(); // Added identity_number
            $table->string('client_birth')->nullable();
            $table->string('electronic_instrument')->nullable();
            $table->string('schema')->nullable();
            $table->string('city_name');
            $table->string('district_name');
            $table->string('price', 255);
            $table->string('location');
            $table->enum('status', ['pending', 'approve', 'refused'])->default('pending');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schemas');
    }
};
