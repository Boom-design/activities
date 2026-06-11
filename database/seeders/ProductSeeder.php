<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            ['name' => 'Laravel', 'details' => 'Laravel posts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PHP', 'details' => 'PHP posts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'JQuery', 'details' => 'JQuery posts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'NodeJS', 'details' => 'NodeJS posts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ajax', 'details' => 'Ajax posts', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Codeigniter', 'details' => 'Codeigniter posts', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
