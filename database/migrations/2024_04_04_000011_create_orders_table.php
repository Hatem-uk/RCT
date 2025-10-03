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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('cost')->nullable();
            $table->string('lat')->nullable();
            $table->string('long')->nullable();
            $table->string('location')->nullable();
            $table->enum('status', ['pending', 'canceled', 'accepted'])->nullable();
            $table
                ->enum('agreement', ['no', 'yes', 'pending'])
                ->default('pending');
                $table->string('finalforms')->nullable();
                $table->string('streatdetail')->nullable();
                $table->string('floorcount')->nullable();
                $table->string('main_type')->nullable();
                $table->string('quantity')->nullable();

            $table->string('landcheckimage')->nullable();
            $table->string('electronicimage')->nullable();
            $table->string('nationalidimage')->nullable();
            $table->string('identity_number')->nullable(); // Added identity_number
            $table->string('client_birth')->nullable();
            $table->string('number')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('areaspace_id')->nullable();
            $table->unsignedBigInteger('build_id')->nullable();
            $table->unsignedBigInteger('buildtype_id')->nullable();
            $table->unsignedBigInteger('design_id')->nullable();
            $table->unsignedBigInteger('sketch_id')->nullable();
            $table->unsignedBigInteger('preferable_id')->nullable();
            $table->unsignedBigInteger('receipt_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
