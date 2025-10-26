<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insert(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'super admin',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:34:34',
    'updated_at' => '2025-05-13 14:34:34',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'employ',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:35:05',
    'updated_at' => '2025-05-13 14:35:05',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'manager',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:35:17',
    'updated_at' => '2025-05-13 14:35:17',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'senior manager',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:35:34',
    'updated_at' => '2025-05-13 14:35:34',
  ),
));
    }
}