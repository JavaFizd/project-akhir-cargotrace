<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positive_words', function (Blueprint $table) {
            $table->id();
            $table->string('word', 80)->unique();
            $table->decimal('weight', 4, 2)->default(1.00);
            $table->string('category', 50)->default('general');
            $table->timestamps();
        });

        Schema::create('negative_words', function (Blueprint $table) {
            $table->id();
            $table->string('word', 80)->unique();
            $table->decimal('weight', 4, 2)->default(1.00);
            $table->string('category', 50)->default('general');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positive_words');
        Schema::dropIfExists('negative_words');
    }
};
