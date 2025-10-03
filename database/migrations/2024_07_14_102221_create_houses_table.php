<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHousesTable extends Migration
{
    public function up()
    {
        Schema::create('houses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('type')->default('houses');
            $table->string('identity');
            $table->string('electronic_instrument');
            $table->string('house_type');
            $table->string('house_name');
            $table->string('city_name');
             $table->string('identity_number')->nullable(); // Added identity_number
            $table->string('client_birth')->nullable();
                        $table->string('client_phone')->nullable();
            $table->string('house_space');
            $table->string('district_name');
            $table->string('price')->nullable();
            $table->text('description');
            $table->string('location');
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->string('image3')->nullable();
            $table->string('image4')->nullable();
            $table->string('status')->nullable();
             $table->timestamp('status_updated_at'); // Added to track status change time
            $table->timestamps();

            // Adding the foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('houses');
    }
}
