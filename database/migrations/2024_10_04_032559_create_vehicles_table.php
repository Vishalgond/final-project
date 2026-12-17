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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_name');
            $table->string('brand');
            $table->string('model');
            $table->string('year');
            $table->text('images');
            $table->string('origin');
            $table->string('condition');
            $table->string('odometer');
            $table->string('mileage');
            $table->string('color');
            $table->string('fuel_type');
            $table->string('vehicle_no');
            $table->integer('owner_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
