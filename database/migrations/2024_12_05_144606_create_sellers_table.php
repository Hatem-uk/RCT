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
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->text('logo')->nullable();
            $table->text('website')->nullable();
            $table->text('id_card')->nullable();
            $table->text('commercial_register')->nullable();
            $table->text('tax_certificate')->nullable();
            $table->text('phone')->nullable();
            $table->text('bank_account_number')->nullable();
            $table->enum('status', ['approved', 'disapproved'])->default('disapproved');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
