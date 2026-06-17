<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade')
                  ->comment('Relasi ke tabel users');

            // ── Data Manual (diinput Coach) ──────────────────
            $table->decimal('weight', 5, 2)
                  ->comment('Berat badan dalam kg');
            $table->decimal('body_fat_percentage', 5, 2)->nullable()
                  ->comment('Persentase lemak tubuh');
            $table->integer('visceral_fat')->nullable()
                  ->comment('Level lemak visceral (1-12)');
            $table->decimal('bone_mass', 5, 2)->nullable()
                  ->comment('Massa tulang dalam kg');
            $table->decimal('muscle_mass', 5, 2)->nullable()
                  ->comment('Massa otot dalam kg');
            $table->decimal('water_percentage', 5, 2)->nullable()
                  ->comment('Kadar air tubuh dalam persen');
            $table->integer('metabolic_age')->nullable()
                  ->comment('Usia metabolisme dalam tahun');
            $table->enum('physical_rating', [
                'sangat_baik', 'baik', 'cukup', 'perlu_perbaikan'
            ])->nullable()->comment('Penilaian fisik oleh Coach');

            // ── Kalkulasi Otomatis (diisi sistem) ────────────
            $table->decimal('bmi', 5, 2)->nullable()
                  ->comment('Body Mass Index — dihitung otomatis');
            $table->enum('bmi_status', [
                'kurus', 'normal', 'overweight', 'obesitas'
            ])->nullable()->comment('Status BMI berdasarkan klasifikasi Asia');
            $table->decimal('bmr', 7, 2)->nullable()
                  ->comment('Basal Metabolic Rate (Mifflin-St Jeor) dalam kkal');

            // ── Metadata ─────────────────────────────────────
            $table->text('notes')->nullable()
                  ->comment('Catatan / rekomendasi dari Coach');
            $table->date('checked_at')
                  ->comment('Tanggal pengecekan dilakukan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_metrics');
    }
};