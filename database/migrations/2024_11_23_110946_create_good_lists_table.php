<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGoodListsTable extends Migration
{
    public function up()
    {
        Schema::create('good_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('item_type'); // Example: oldBuilding, rawLand, schema
            $table->unsignedBigInteger('item_id'); // ID of the associated item
            $table->timestamps();

            // Foreign key to ensure the user exists
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('good_lists');
    }
}
