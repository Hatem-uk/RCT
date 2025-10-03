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
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('neighborhood');
            $table->foreignIdFor(\App\Models\City::class)->nullable()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn('neighborhood');
            if (Schema::hasColumn('sellers', 'city_id')) {
                $table->dropForeign('sellers_city_id_foreign');
                $table->dropColumn('city_id');
            }
        });
    }
};
