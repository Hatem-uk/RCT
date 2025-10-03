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
        Schema::table('orders', function (Blueprint $table) {
            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('areaspace_id')
                ->references('id')
                ->on('areaspaces')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('build_id')
                ->references('id')
                ->on('builds')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('buildtype_id')
                ->references('id')
                ->on('buildtypes')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('design_id')
                ->references('id')
                ->on('designs')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('sketch_id')
                ->references('id')
                ->on('sketches')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('preferable_id')
                ->references('id')
                ->on('preferables')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');

            $table
                ->foreign('receipt_id')
                ->references('id')
                ->on('receipts')
                ->onUpdate('CASCADE')
                ->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['areaspace_id']);
            $table->dropForeign(['build_id']);
            $table->dropForeign(['buildtype_id']);
            $table->dropForeign(['design_id']);
            $table->dropForeign(['sketch_id']);
            $table->dropForeign(['preferable_id']);
            $table->dropForeign(['receipt_id']);
        });
    }
};
