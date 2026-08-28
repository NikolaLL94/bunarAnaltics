<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProtokSeeder extends Seeder
{
    public function run(): void
    {
        //DB::table('protok')->truncate();
        //::table('bunari_frekvencije')->truncate();
        //DB::table('bunari')->truncate();

        \App\Models\Bunar::create(['lokacija' => 'Beograd']);

        $bunarId = 1;

        $data = [
            // 2026
            ['godina' => 2026, 'mesec' => 1,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 2,  'broj_dana' => 28, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 3,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 4,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 5,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 6,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2026, 'mesec' => 7,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],

            // 2025
            ['godina' => 2025, 'mesec' => 1,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 2,  'broj_dana' => 28, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 3,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 4,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 5,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 6,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 7,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 8,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 9,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 10, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 11, 'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2025, 'mesec' => 12, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],

            // 2024
            ['godina' => 2024, 'mesec' => 2,  'broj_dana' => 29, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 3,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 4,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 5,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 6,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 7,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 8,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 9,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 10, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 11, 'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2024, 'mesec' => 12, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],

            // 2023
            ['godina' => 2023, 'mesec' => 1,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 2,  'broj_dana' => 28, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 3,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 4,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 5,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 6,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 7,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 8,  'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 9,  'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 10, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 11, 'broj_dana' => 30, 'broj_sati' => 7,  'bunar_id' => $bunarId],
            ['godina' => 2023, 'mesec' => 12, 'broj_dana' => 31, 'broj_sati' => 7,  'bunar_id' => $bunarId],
        ];

        DB::table('protok')->insert($data);


    }
}
