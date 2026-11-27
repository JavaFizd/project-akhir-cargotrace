<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ports', function (Blueprint $table) {
            $table->id();
            $table->string('unlocode', 12)->unique()->nullable();
            $table->string('wpi_index', 32)->nullable();
            $table->string('name', 150)->index();
            $table->char('country_code', 2)->index();
            $table->string('country_name', 120)->index();
            $table->string('region', 80)->index();
            $table->string('harbor_size', 24)->default('LARGE');
            $table->string('harbor_type', 40)->default('COASTAL_NATURAL');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('timezone', 64)->default('UTC');
            $table->decimal('max_draft_m', 5, 2)->nullable();
            $table->string('congestion_level', 20)->default('LOW')->index();
            $table->boolean('is_strategic_hub')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ports');
    }
};
