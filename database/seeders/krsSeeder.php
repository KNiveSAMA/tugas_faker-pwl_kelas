<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class krsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    for ($i = 0; $i < 10; $i++) {
        DB::table('krs')->insert([
            'student_code' => rand(1, 10),
            'major_code' => rand(1, 3),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
}
