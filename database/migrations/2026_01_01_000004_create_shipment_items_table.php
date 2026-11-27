<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('sku', 60)->nullable();
            $table->string('name');
            $table->string('hs_code', 24)->nullable();
            $table->string('category', 60)->default('Industrial');
            $table->integer('quantity')->default(1);
            $table->string('unit', 24)->default('PCS');
            $table->decimal('weight_kg', 12, 2)->default(0);
            $table->decimal('volume_cbm', 12, 2)->default(0);
            $table->decimal('unit_value_usd', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
