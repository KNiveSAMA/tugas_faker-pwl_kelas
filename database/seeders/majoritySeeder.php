<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class majoritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 3; $i++) {
        DB::table('majority')->insert([
            'majority' => fake()->word(),
            'workload' => fake()->numberBetween(2, 6),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    }
}
