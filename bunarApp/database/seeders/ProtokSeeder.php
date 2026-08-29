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
        \App\Models\Bunar::create(['lokacija' => 'Beograd 2']);

        $bunarId = 1;

        $data = [
            // 2026
            ['godina' => 2026, 'mesec' => 1,  'bunar_id' => $bunarId, 'utrosak_vode' => 731,   'utrosak_kanalizacije' => 731,   'cena' => 169163.38],
            ['godina' => 2026, 'mesec' => 2,  'bunar_id' => $bunarId, 'utrosak_vode' => 664,   'utrosak_kanalizacije' => 664,   'cena' => 162302.06],
            ['godina' => 2026, 'mesec' => 3,  'bunar_id' => $bunarId, 'utrosak_vode' => 789,   'utrosak_kanalizacije' => 789,   'cena' => 192697.81],
            ['godina' => 2026, 'mesec' => 4,  'bunar_id' => $bunarId, 'utrosak_vode' => 1130,  'utrosak_kanalizacije' => 1130,  'cena' => 275617.41],
            ['godina' => 2026, 'mesec' => 5,  'bunar_id' => $bunarId, 'utrosak_vode' => 1276,  'utrosak_kanalizacije' => 1276,  'cena' => 311119.66],
            ['godina' => 2026, 'mesec' => 6,  'bunar_id' => $bunarId, 'utrosak_vode' => 1863,  'utrosak_kanalizacije' => 1863,  'cena' => 453858.09],
            ['godina' => 2026, 'mesec' => 7,  'bunar_id' => $bunarId, 'utrosak_vode' => 2349,  'utrosak_kanalizacije' => 2349,  'cena' => 572036.77],

            // 2025
            ['godina' => 2025, 'mesec' => 1,  'bunar_id' => $bunarId, 'utrosak_vode' => 10862, 'utrosak_kanalizacije' => 10862, 'cena' => 2264916.17],
            ['godina' => 2025, 'mesec' => 2,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584,  'cena' => 2129066.69],
            ['godina' => 2025, 'mesec' => 3,  'bunar_id' => $bunarId, 'utrosak_vode' => 7987,  'utrosak_kanalizacije' => 7987,  'cena' => 1774424.09],
            ['godina' => 2025, 'mesec' => 4,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584, 'cena' => 2129066.69],
            ['godina' => 2025, 'mesec' => 5,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584, 'cena' => 2129066.69],
            ['godina' => 2025, 'mesec' => 6,  'bunar_id' => $bunarId, 'utrosak_vode' => 8945,  'utrosak_kanalizacije' => 8945, 'cena' => 1987165.23],
            ['godina' => 2025, 'mesec' => 7,  'bunar_id' => $bunarId, 'utrosak_vode' => 10223, 'utrosak_kanalizacije' => 10223, 'cena' => 2270968.14],
            ['godina' => 2025, 'mesec' => 8,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584, 'cena' => 2129066.69],
            ['godina' => 2025, 'mesec' => 9,  'bunar_id' => $bunarId, 'utrosak_vode' => 7786,  'utrosak_kanalizacije' => 7786, 'cena' => 1729788.43],
            ['godina' => 2025, 'mesec' => 10, 'bunar_id' => $bunarId, 'utrosak_vode' => 2770,  'utrosak_kanalizacije' => 2770, 'cena' => 615895.34],
            ['godina' => 2025, 'mesec' => 11, 'bunar_id' => $bunarId, 'utrosak_vode' => 590,   'utrosak_kanalizacije' => 590,   'cena' => 131786.29],
            ['godina' => 2025, 'mesec' => 12, 'bunar_id' => $bunarId, 'utrosak_vode' => 109,   'utrosak_kanalizacije' => 109,   'cena' => 24972.39],

            // 2024
            ['godina' => 2024, 'mesec' => 2,  'bunar_id' => $bunarId, 'utrosak_vode' => 12987, 'utrosak_kanalizacije' => 12987, 'cena' => 2402663.96],
            ['godina' => 2024, 'mesec' => 3,  'bunar_id' => $bunarId, 'utrosak_vode' => 5594,  'utrosak_kanalizacije' => 5594,  'cena' => 1057868.41],
            ['godina' => 2024, 'mesec' => 4,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584, 'cena' => 1811942.51],
            ['godina' => 2024, 'mesec' => 5,  'bunar_id' => $bunarId, 'utrosak_vode' => 10223, 'utrosak_kanalizacije' => 10223, 'cena' => 1932707.76],
            ['godina' => 2024, 'mesec' => 6,  'bunar_id' => $bunarId, 'utrosak_vode' => 10862, 'utrosak_kanalizacije' => 10862, 'cena' => 2053473.01],
            ['godina' => 2024, 'mesec' => 7,  'bunar_id' => $bunarId, 'utrosak_vode' => 9264,  'utrosak_kanalizacije' => 9264, 'cena' => 1751465.39],
            ['godina' => 2024, 'mesec' => 8,  'bunar_id' => $bunarId, 'utrosak_vode' => 9264,  'utrosak_kanalizacije' => 9264, 'cena' => 1751465.39],
            ['godina' => 2024, 'mesec' => 9,  'bunar_id' => $bunarId, 'utrosak_vode' => 9584,  'utrosak_kanalizacije' => 9584, 'cena' => 1811942.51],
            ['godina' => 2024, 'mesec' => 10, 'bunar_id' => $bunarId, 'utrosak_vode' => 9904,  'utrosak_kanalizacije' => 9904, 'cena' => 1872419.62],
            ['godina' => 2024, 'mesec' => 11, 'bunar_id' => $bunarId, 'utrosak_vode' => 9904,  'utrosak_kanalizacije' => 9904, 'cena' => 1872419.62],
            ['godina' => 2024, 'mesec' => 12, 'bunar_id' => $bunarId, 'utrosak_vode' => 46225, 'utrosak_kanalizacije' => 46225, 'cena' => 1630700.14],

            // 2023
            ['godina' => 2023, 'mesec' => 1,  'bunar_id' => $bunarId, 'utrosak_vode' => 5794, 'utrosak_kanalizacije' => 5794, 'cena' => 877438.84],
            ['godina' => 2023, 'mesec' => 2,  'bunar_id' => $bunarId, 'utrosak_vode' => 6194, 'utrosak_kanalizacije' => 6194, 'cena' => 998411.60],
            ['godina' => 2023, 'mesec' => 3,  'bunar_id' => $bunarId, 'utrosak_vode' => 5594, 'utrosak_kanalizacije' => 5594, 'cena' => 953011.34],
            ['godina' => 2023, 'mesec' => 4,  'bunar_id' => $bunarId, 'utrosak_vode' => 6394, 'utrosak_kanalizacije' => 6394, 'cena' => 1089217.74],
            ['godina' => 2023, 'mesec' => 5,  'bunar_id' => $bunarId, 'utrosak_vode' => 7393, 'utrosak_kanalizacije' => 7393, 'cena' => 1259305.48],
            ['godina' => 2023, 'mesec' => 6,  'bunar_id' => $bunarId, 'utrosak_vode' => 5394, 'utrosak_kanalizacije' => 5394, 'cena' => 918959.74],
            ['godina' => 2023, 'mesec' => 7,  'bunar_id' => $bunarId, 'utrosak_vode' => 6593, 'utrosak_kanalizacije' => 6593, 'cena' => 1123099.08],
            ['godina' => 2023, 'mesec' => 8,  'bunar_id' => $bunarId, 'utrosak_vode' => 5794, 'utrosak_kanalizacije' => 5794, 'cena' => 987062.95],
            ['godina' => 2023, 'mesec' => 9,  'bunar_id' => $bunarId, 'utrosak_vode' => 5594, 'utrosak_kanalizacije' => 5594, 'cena' => 953011.34],
            ['godina' => 2023, 'mesec' => 10, 'bunar_id' => $bunarId, 'utrosak_vode' => 6194, 'utrosak_kanalizacije' => 6194, 'cena' => 1055166.14],
            ['godina' => 2023, 'mesec' => 11, 'bunar_id' => $bunarId, 'utrosak_vode' => 6793, 'utrosak_kanalizacije' => 6793, 'cena' => 1157150.68],
            ['godina' => 2023, 'mesec' => 12, 'bunar_id' => $bunarId, 'utrosak_vode' => 4995, 'utrosak_kanalizacije' => 4995, 'cena' => 851026.80],
        ];
        DB::table('potrosnje')->insert($data);


    }
}
