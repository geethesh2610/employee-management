<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('sections')->insert(array (
  0 => 
  array (
    'id' => 1,
    'session_name' => 'FULL DAY',
    'created_at' => '2025-05-16 20:24:22',
    'updated_at' => '2025-05-16 20:24:22',
  ),
  1 => 
  array (
    'id' => 2,
    'session_name' => 'HALF DAY',
    'created_at' => '2025-05-16 20:24:22',
    'updated_at' => '2025-05-16 20:24:22',
  ),
));
    }
}