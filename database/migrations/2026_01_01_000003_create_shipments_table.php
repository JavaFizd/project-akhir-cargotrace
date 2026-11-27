<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 40)->unique();
            $table->string('reference_number', 60)->nullable()->index();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('carrier_id')->constrained('carriers')->restrictOnDelete();
            $table->foreignId('origin_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('destination_location_id')->constrained('locations')->restrictOnDelete();
            $table->foreignId('current_location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('current_location_name')->nullable();
            $table->string('cargo_type', 80);
            $table->text('cargo_description')->nullable();
            $table->string('incoterms', 16)->default('CIF');
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->decimal('volume_cbm', 12, 2)->default(0);
            $table->decimal('declared_value_usd', 14, 2)->default(0);
            $table->char('currency_code', 3)->default('USD');
            $table->string('current_status', 24)->default('CREATED')->index();
            $table->dateTime('expected_departure');
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('expected_arrival')->index();
            $table->dateTime('estimated_arrival')->index();
            $table->dateTime('actual_arrival')->nullable();
            $table->boolean('is_delayed')->default(false)->index();
            $table->integer('delay_hours')->default(0);
            $table->string('delay_severity', 16)->nullable()->index(); // LOW, MEDIUM, HIGH
            $table->text('delay_reason')->nullable();
            $table->integer('delay_threshold_hours')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'current_status']);
            $table->index(['carrier_id', 'current_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
