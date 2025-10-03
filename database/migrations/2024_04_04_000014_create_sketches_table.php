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
        Schema::create('sketches', function (Blueprint $table) {
             $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('image1')->nullable();
        $table->string('image2')->nullable();
        $table->string('image3')->nullable();
            $table->text('description');
            $table->decimal('price')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sketches');
    }
};
