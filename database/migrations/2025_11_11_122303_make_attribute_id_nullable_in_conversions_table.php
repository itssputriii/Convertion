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
        Schema::table('conversions', function (Blueprint $table) {
            $table->dropForeign(['attribute_id']);
            $table->unsignedBigInteger('attribute_id')->nullable()->change();
            $table->foreign('attribute_id')
                  ->references('id')
                  ->on('stock_attributes')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversions', function (Blueprint $table) {
            $table->dropForeign(['attribute_id']);
            $table->unsignedBigInteger('attribute_id')->nullable(false)->change();
            $table->foreign('attribute_id')
                  ->references('id')
                  ->on('stock_attributes')
                  ->onDelete('cascade');
        });
    }
};
