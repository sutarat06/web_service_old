<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // ไว้สำหรับเรียก seeder อื่นๆ ที่เราสร้างขึ้นมา
        $this->call(GroupSeeder::class);
        $this->call(SubjectSeeder::class);

        //ใช้สำหรับเรียก model Student ที่อ้างอิงไป factory 
        \App\Models\Student::factory(100)->create();
        \App\Models\Teacher::factory(100)->create();
        \App\Models\SubjectTeacher::factory(100)->create();
        // \App\Models\User::factory(1)->create();


        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
