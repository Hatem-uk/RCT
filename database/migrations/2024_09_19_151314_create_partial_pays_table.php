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
        Schema::create('partial_pays', function (Blueprint $table) {
            $table->id();
            $table->morphs('payable');
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->string('status')->default('pending'); //paid,fail
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partial_pies');
    }
};
