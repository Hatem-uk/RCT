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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('device_key')->nullable();
            $table->integer('delay')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->string('role')->default('user'); // Default role
            $table->string('api_token', 80)->unique()->nullable()->default(null); // API token
            $table->string('fcm_token')->nullable(); // FCM token
            $table->timestamp('phone_verified_at')->nullable(); // Add this line for phone verification

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
