<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('subjects')->insert([
            [
                'title' => 'ภาษาไทย',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'ภาษาอังกฤษ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'คณิตศาสตร์',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'วิทยาศาสตร์',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
