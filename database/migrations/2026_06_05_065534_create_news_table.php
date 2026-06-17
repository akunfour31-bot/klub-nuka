<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()->onDelete('cascade')
                  ->comment('Coach yang menulis berita');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->enum('category', ['info', 'promo', 'event', 'tips'])
                  ->default('info');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};