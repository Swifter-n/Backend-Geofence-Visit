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
        Schema::create('vehicle_locations', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_id')->index();
            $table->string('alias');
            $table->timestamp('gps_time');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('speed')->default(0);
            $table->integer('course')->default(0);
            $table->string('street_name')->nullable();
            $table->string('sub_district')->nullable();
            $table->string('district')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('engine_status')->nullable();
            $table->string('ip4_compressor')->nullable();
            $table->decimal('temperature1', 5, 2)->nullable();
            $table->decimal('temperature2', 5, 2)->nullable();
            $table->decimal('rolling_hour_temp1', 8, 2)->nullable();
            $table->decimal('rolling_hour_temp2', 8, 2)->nullable();
            $table->decimal('rolling_hour_min_temp12', 8, 2)->nullable();
            $table->decimal('odo_km', 10, 2)->nullable();
            $table->decimal('odo_hm', 10, 2)->nullable();
            $table->string('current_zone_name')->nullable();
            $table->decimal('today_km', 10, 2)->nullable();
            $table->string('current_shipment')->nullable();
            $table->timestamp('eta_dt')->nullable();
            $table->json('raw_data')->nullable(); // Store original API response
            $table->timestamps();
            
            $table->index(['vehicle_id', 'gps_time']);
            $table->index(['latitude', 'longitude']);
            $table->index('created_at');
            $table->unique(['vehicle_id', 'gps_time'], 'vehicle_gpstime_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_locations');
    }
};
