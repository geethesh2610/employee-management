<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('departments')->insert(array (
  0 => 
  array (
    'id' => 1,
    'dept_name' => 'IT',
    'code' => 'IT001',
    'created_at' => '2025-05-16 19:07:33',
    'updated_at' => '2025-05-16 19:07:33',
  ),
  1 => 
  array (
    'id' => 2,
    'dept_name' => 'HR',
    'code' => 'HR13',
    'created_at' => '2025-05-16 19:09:16',
    'updated_at' => '2025-05-16 19:09:16',
  ),
  2 => 
  array (
    'id' => 3,
    'dept_name' => 'SALES',
    'code' => 'SL01',
    'created_at' => '2025-05-15 19:09:56',
    'updated_at' => '2025-05-15 19:10:54',
  ),
  3 => 
  array (
    'id' => 4,
    'dept_name' => 'MARKETING',
    'code' => 'MR12',
    'created_at' => '2025-05-14 19:11:06',
    'updated_at' => '2025-05-14 19:11:06',
  ),
  4 => 
  array (
    'id' => 5,
    'dept_name' => 'ACCOUNTS',
    'code' => 'AC12',
    'created_at' => '2025-05-14 19:11:39',
    'updated_at' => '2025-05-14 19:11:39',
  ),
  5 => 
  array (
    'id' => 6,
    'dept_name' => 'digital marketing',
    'code' => 'DM01',
    'created_at' => '2025-05-25 05:42:51',
    'updated_at' => '2025-05-25 05:42:51',
  ),
  6 => 
  array (
    'id' => 7,
    'dept_name' => 'uiux',
    'code' => 'ui2301',
    'created_at' => '2025-05-28 13:52:41',
    'updated_at' => '2025-05-28 13:52:41',
  ),
));
    }
}