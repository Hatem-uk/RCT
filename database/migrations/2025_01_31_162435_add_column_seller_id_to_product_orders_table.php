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
        Schema::table('product_orders', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\Seller::class)->nullable()->after('uuid')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropForeign('product_orders_seller_id_foreign');
            $table->dropIndex('product_orders_seller_id_foreign');
            $table->dropColumn('seller_id');
        });
    }
};
