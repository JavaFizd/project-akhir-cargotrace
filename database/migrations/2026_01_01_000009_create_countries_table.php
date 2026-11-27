<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->char('iso2', 2)->unique();
            $table->char('iso3', 3)->unique();
            $table->string('name', 120)->index();
            $table->string('official_name')->nullable();
            $table->string('region', 60)->index();
            $table->string('subregion', 80)->nullable();
            $table->string('capital', 100)->nullable();
            $table->char('currency_code', 3)->default('USD')->index();
            $table->string('currency_name', 80)->nullable();
            $table->string('currency_symbol', 16)->nullable();
            $table->json('languages')->nullable();
            $table->json('timezones')->nullable();
            $table->string('primary_timezone', 64)->default('UTC');
            $table->decimal('latitude', 10, 7)->default(0);
            $table->decimal('longitude', 10, 7)->default(0);
            $table->string('flag_emoji', 16)->nullable();
            $table->string('flag_svg_url', 255)->nullable();
            $table->unsignedBigInteger('population')->nullable();
            $table->decimal('gdp_usd', 20, 2)->nullable();
            $table->decimal('inflation_pct', 8, 3)->nullable();
            $table->decimal('exports_usd', 20, 2)->nullable();
            $table->decimal('imports_usd', 20, 2)->nullable();
            $table->decimal('interest_rate_pct', 8, 3)->nullable();
            $table->json('macro_history')->nullable();
            $table->json('weather_snapshot')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
