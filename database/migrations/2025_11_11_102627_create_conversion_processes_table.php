<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('conversion_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversion_id')
                  ->constrained('conversions')
                  ->onDelete('cascade');
            $table->unsignedInteger('quantity_made');
            $table->json('used_attributes');
            $table->timestamp('processed_at')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversion_processes');
    }
};
