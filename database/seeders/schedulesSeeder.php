<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class schedulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    for ($i = 0; $i < 5; $i++) {
        DB::table('schedules')->insert([
            'major_code' => rand(1, 3),
            'teacher_code' => rand(1, 5),
            'class' => fake()->randomLetter(),
            'day' => fake()->dayOfWeek(),
            'hour' => fake()->time(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
}
