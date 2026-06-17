<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('questionnaire_id')
                  ->constrained()->onDelete('cascade');
            $table->text('question_text');
            $table->enum('type', ['text', 'radio', 'checkbox', 'scale'])
                  ->default('text')
                  ->comment('text=isian, radio=pilihan tunggal, checkbox=pilihan ganda, scale=skala 1-5');
            $table->json('options')->nullable()
                  ->comment('Pilihan jawaban untuk tipe radio & checkbox');
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};