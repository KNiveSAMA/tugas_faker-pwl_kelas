<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class teacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 5; $i++) {
        DB::table('teachers')->insert([
            'name' => fake()->name(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    }
}
