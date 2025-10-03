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
        Schema::create('sketch_and_designs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sketch_id');
                                    $table->string('type')->default('sketch_and_designs');

                $table->text('description');
                $table->string('orderNumber');
                $table->string('status')->default('pending');
                $table->unsignedBigInteger('user_id');
                $table->timestamps();

                // Foreign key constraint
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sketch_and_designs');
    }
};
