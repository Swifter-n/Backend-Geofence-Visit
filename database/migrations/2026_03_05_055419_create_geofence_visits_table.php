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
        Schema::create('geofence_visits', function (Blueprint $table) {
            $table->id();
            $table->string('vehicle_id')->index();
            $table->string('vehicle_alias');
            $table->string('rute_id');
            $table->dateTime('gps_time')->nullable();
            $table->string('outlet_site_id')->index();
            $table->string('outlet_name');
            $table->string('delivery_type')->nullable();
            $table->boolean('is_valid_schedule')->default(false);
            $table->dateTime('entry_time');
            $table->dateTime('exit_time')->nullable();
            $table->decimal('entry_temp', 8, 2)->default(0);
            $table->decimal('exit_temp', 8, 2)->default(0);
            $table->decimal('entry_dist_m', 10, 2)->default(0);
            $table->decimal('min_dist_m', 10, 2)->default(0);
            $table->integer('duration_min')->default(0);
            $table->string('status')->index();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('geofence_visits');
    }
};
