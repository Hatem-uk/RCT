<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('raw_lands', function (Blueprint $table) {
            $table->string('user_status')->default('pending');
            $table->boolean('agreed_terms')->default(false);
        });

        Schema::table('old_buildings', function (Blueprint $table) {
            $table->string('user_status')->default('pending');
            $table->boolean('agreed_terms')->default(false);

        });

        Schema::table('schemas', function (Blueprint $table) {
            $table->string('user_status')->default('pending');
            $table->boolean('agreed_terms')->default(false);

        });
    }

    public function down()
    {
        Schema::table('raw_lands', function (Blueprint $table) {
            $table->dropColumn('user_status');
            $table->dropColumn('agreed_terms');
        });

        Schema::table('old_buildings', function (Blueprint $table) {
            $table->dropColumn('user_status');
            $table->dropColumn('agreed_terms');
        });

        Schema::table('schemas', function (Blueprint $table) {
            $table->dropColumn('user_status');
            $table->dropColumn('agreed_terms');
        });
    }
};
