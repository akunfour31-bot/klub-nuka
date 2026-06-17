<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('response_id')
                  ->constrained('questionnaire_responses')->onDelete('cascade');
            $table->foreignId('question_id')
                  ->constrained()->onDelete('cascade');
            $table->text('answer_text')->nullable()
                  ->comment('Untuk tipe text dan scale');
            $table->json('answer_options')->nullable()
                  ->comment('Untuk tipe checkbox (array pilihan yang dipilih)');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_answers');
    }
};