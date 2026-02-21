<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StagiaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('stagiaires')->insert([
            [
                'first_name' => 'mohamed',
                'last_name'=> 'ibourki',
                'email' => 'mohamed@gmail.com',
                'phone' => 612345678,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'first_name' => 'saad',
                'last_name'=> 'kanani',
                'email'=> 'ahmed@gmail.com',
                'phone'=> 613245678,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
