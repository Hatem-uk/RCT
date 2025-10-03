<?php
// database/migrations/xxxx_xx_xx_create_design_and_sketches_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDesignAndSketchesTable extends Migration
{
    public function up()
    {
      Schema::create('design_and_sketches', function (Blueprint $table) {
           $table->id();
        $table->unsignedBigInteger('design_id');
                    $table->string('type')->default('design_and_sketches');

        $table->text('description');
        $table->string('orderNumber');
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->unsignedBigInteger('user_id');
        $table->timestamps();

        // Foreign key constraint
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('design_and_sketches');
    }
}
