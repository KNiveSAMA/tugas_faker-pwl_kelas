<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class studentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    for ($i = 0; $i < 10; $i++) {
        DB::table('students')->insert([
            'teacher_code' => rand(1, 5), 
            'name' => fake()->name(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
}
