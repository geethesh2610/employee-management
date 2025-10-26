<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('statuses')->insert(array (
  0 => 
  array (
    'id' => 1,
    'status_name' => 'approve',
    'created_at' => '2025-05-16 20:25:23',
    'updated_at' => '2025-05-16 20:25:23',
  ),
  1 => 
  array (
    'id' => 2,
    'status_name' => 'reject',
    'created_at' => '2025-05-15 20:25:45',
    'updated_at' => '2025-05-16 20:25:45',
  ),
  2 => 
  array (
    'id' => 3,
    'status_name' => 'pending',
    'created_at' => '2025-05-16 20:25:45',
    'updated_at' => '2025-05-16 20:25:45',
  ),
));
    }
}