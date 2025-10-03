<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('location_orders', function (Blueprint $table) {
            $table->id();
            $table->string('city');
            $table->string('district');
            $table->string('phone');
            $table->foreignId('product_order_id')
                ->constrained('product_order_items')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('location_orders');
    }
};
