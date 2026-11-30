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
        Schema::create('car_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_model_id')
                ->constrained('car_models')
                ->cascadeOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('price_otr');
            $table->string('transmission')->nullable();
            $table->string('powertrain_detail')->nullable();
            $table->string('power_output')->nullable();
            $table->string('range_or_efficiency')->nullable();
            $table->unsignedSmallInteger('seat_capacity')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_variants');
    }
};
