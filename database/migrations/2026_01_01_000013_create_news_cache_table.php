<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news_cache', function (Blueprint $table) {
            $table->id();
            $table->char('country_code', 2)->nullable()->index();
            $table->string('topic', 60)->default('logistics')->index();
            $table->string('title', 300);
            $table->text('description')->nullable();
            $table->string('url', 500);
            $table->char('url_hash', 64)->unique();
            $table->string('source_name', 120)->default('Global Trade Wire');
            $table->string('image_url', 500)->nullable();
            $table->timestamp('published_at')->useCurrent()->index();
            $table->string('sentiment_label', 20)->default('Neutral')->index();
            $table->integer('sentiment_score')->default(0);
            $table->json('positive_hits')->nullable();
            $table->json('negative_hits')->nullable();
            $table->timestamp('fetched_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news_cache');
    }
};
