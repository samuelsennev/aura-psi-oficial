<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Admin::factory(1)->create([
            'user_id' => 1,
            'role' => 1
        ]);


        // \App\Models\Psychologist::factory(20)->create();

        // \App\Models\Psychologist::factory(10)->create([
        //     'name' => '',
        //     'email' => 'test@example.com',
        //     'price' => 150.00
        // ]);
    }
}
