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
        Schema::table('vehicle_mobiles', function (Blueprint $table) {
            $table->string('vehicle_id');
            $table->string('vehicle_alias')->nullable();
            $table->string('rute_id')->nullable();
            $table->dateTime('gps_time')->nullable();
            $table->string('outlet_site_id');
            $table->string('outlet_name')->nullable();
            $table->string('delivery_type')->nullable();
            $table->dateTime('entry_time')->nullable();
            $table->dateTime('exit_time')->nullable();
            $table->decimal('entry_temp', 8, 2)->default(0);
            $table->decimal('exit_temp', 8, 2)->default(0);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_mobiles', function (Blueprint $table) {
            $table->dropColumn([
                'vehicle_id', 'vehicle_alias', 'rute_id', 'gps_time', 
                'outlet_site_id', 'outlet_name', 'delivery_type', 
                'entry_time', 'exit_time', 'entry_temp', 'exit_temp', 
                'latitude', 'longitude'
            ]);
        });
    }
};
