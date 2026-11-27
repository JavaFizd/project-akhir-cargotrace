<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('location_name');
            $table->string('event_type', 32)->default('CHECKPOINT')->index();
            $table->string('status_snapshot', 24)->index();
            $table->string('transport_mode', 20)->default('SEA'); // LAND, SORTING, SEA, AIR
            $table->string('vehicle_info', 120)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description');
            $table->boolean('is_exception')->default(false)->index();
            $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('event_time')->index();
            $table->timestamps();

            $table->index(['shipment_id', 'event_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
