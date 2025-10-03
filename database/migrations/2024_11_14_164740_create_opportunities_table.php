<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_opportunities_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->nullable(); // Foreign key to User
            $table->string('name')->nullable();
            $table->string('image1')->nullable();
            $table->string('image2')->nullable();
            $table->string('image3')->nullable();
            $table->string('image4')->nullable();
            $table->string('location');
            $table->string('total_price');
            $table->string('opportunity_price');
            $table->string('percent_number');
            $table->string('number_time');
            $table->string('opportunity_count');
            $table->string('description');
            $table->integer('number_opportunity_pay')->default(1); // Add the field to track the number of opportunities paid

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('opportunities');
    }
};

