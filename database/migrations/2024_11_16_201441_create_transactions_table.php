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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->morphs('payable');
            $table->text('payment_info');
            $table->text('oper_info');
            $table->foreignId('opportunity_id')->constrained()->onDelete('cascade'); // References opportunities
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // References users
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('SAR');
            $table->string('status')->default('pending'); // Status: pending, success, failed
            $table->string('transaction_id')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
