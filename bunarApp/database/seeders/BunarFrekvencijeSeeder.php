<?php

                namespace Database\Seeders;

                use Illuminate\Database\Seeder;
                use Illuminate\Support\Facades\DB;

                class BunarFrekvencijeSeeder extends Seeder
                {
                    public function run(): void
                    {
                        DB::table('bunari_frekvencije')->insert([
                                            // Bunar 1
                                            [
                                                'bunar_id' => 1,
                                                'frekvencija' => 8.5,
                                                'start_date' => '2026-04-01',
                                                'end_date' => '2026-07-17',
                                            ],
                                            [
                                                'bunar_id' => 1,
                                                'frekvencija' => 7.1,
                                                'start_date' => '2026-07-18',
                                                'end_date' => null,
                                            ],

                                            // Bunar 2
                                            [
                                                'bunar_id' => 1,
                                                'frekvencija' => 9.3,
                                                'start_date' => '2026-04-01',
                                                'end_date' => '2026-07-17',
                                            ],
                                            [
                                                'bunar_id' => 1,
                                                'frekvencija' => 7.9,
                                                'start_date' => '2026-07-18',
                                                'end_date' => null,
                                            ],
                                        ]);



                    }
                }
