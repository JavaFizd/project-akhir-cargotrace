<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('currency_rates', function (Blueprint $table) {
            $table->id();
            $table->char('base_currency', 3)->default('USD')->index();
            $table->char('target_currency', 3)->index();
            $table->decimal('rate', 16, 6);
            $table->decimal('previous_rate', 16, 6)->nullable();
            $table->decimal('change_pct', 8, 4)->default(0);
            $table->string('source', 60)->default('exchangerate-api');
            $table->json('history_30d')->nullable();
            $table->timestamp('recorded_at')->useCurrent()->index();
            $table->timestamps();

            $table->unique(['base_currency', 'target_currency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('currency_rates');
    }
};
