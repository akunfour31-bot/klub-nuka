<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\HealthMetric;
use App\Models\News; // <-- TAMBAHAN: Jangan lupa import model News
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Buat Akun Coach ────────────────────────────────
        $coach = User::create([
            'name'       => 'Coach Karina',
            'email'      => 'coach@klubnuka.id',
            'password'   => Hash::make('password'),
            'role'       => 'coach',
            'phone'      => '0811-2233-4455',
            'birth_date' => '1990-03-15',
            'gender'     => 'female',
            'height'     => 163,
        ]);

        // ── 2. Buat Akun Member Contoh ────────────────────────
        $member = User::create([
            'name'       => 'Sari Dewi',
            'email'      => 'member@klubnuka.id',
            'password'   => Hash::make('password'),
            'role'       => 'member',
            'phone'      => '0812-3456-7890',
            'birth_date' => '1997-05-14',
            'gender'     => 'female',
            'height'     => 160,
        ]);

        // ── 3. Buat Riwayat Health Metrics untuk Member ───────
        $checkDates = [
            Carbon::now()->subWeeks(4),
            Carbon::now()->subWeeks(3),
            Carbon::now()->subWeeks(2),
            Carbon::now()->subWeek(),
            Carbon::now(),
        ];

        $weights = [72.1, 71.0, 70.2, 69.7, 68.5];

        foreach ($checkDates as $index => $date) {
            HealthMetric::create([
                'user_id'             => $member->id,
                'weight'              => $weights[$index],
                'body_fat_percentage' => 26.2 - ($index * 0.42),
                'visceral_fat'        => $index < 3 ? 5 : 4,
                'bone_mass'           => 2.8,
                'muscle_mass'         => 42.6 + ($index * 0.4),
                'water_percentage'    => 54.3 + ($index * 0.47),
                'metabolic_age'       => 32 - $index,
                'physical_rating'     => $index >= 3 ? 'baik' : 'cukup',
                'notes'               => $index === 4
                    ? 'Progres sangat baik! Berat turun 1.2 kg dari minggu lalu.'
                    : null,
                'checked_at'          => $date->toDateString(),
            ]);
        }

        // ── 4. Buat 3 Member Tambahan ─────────────────────────
        $extraMembers = [
            ['name' => 'Budi Raharjo',  'email' => 'budi@test.id',  'gender' => 'male',   'height' => 172, 'birth_date' => '1989-07-20', 'weight' => 85.2],
            ['name' => 'Rina Putri',    'email' => 'rina@test.id',   'gender' => 'female', 'height' => 158, 'birth_date' => '1999-02-10', 'weight' => 55.8],
            ['name' => 'Adi Wibowo',    'email' => 'adi@test.id',    'gender' => 'male',   'height' => 168, 'birth_date' => '1983-11-30', 'weight' => 78.3],
        ];

        foreach ($extraMembers as $data) {
            $u = User::create([
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => Hash::make('password'),
                'role'       => 'member',
                'gender'     => $data['gender'],
                'height'     => $data['height'],
                'birth_date' => $data['birth_date'],
            ]);

            HealthMetric::create([
                'user_id'    => $u->id,
                'weight'     => $data['weight'],
                'checked_at' => Carbon::now()->subDays(rand(1, 3))->toDateString(),
            ]);
        }

        // ── 5. Buat Data Berita Dummy ───────────────────────────
        // <-- TAMBAHAN: Menjana 10 data berita dummy secara automatik
        News::factory(10)->create();
    }
}