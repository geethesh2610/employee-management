<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegulizationsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('regulizations')->insert(array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 5,
    'type' => 'regulization',
    'regulization_date' => '2025-05-19',
    'session' => 'FULL DAY',
    'reason' => 'miss punch',
    'status' => 'approved',
    'created_at' => '2025-05-21 09:23:03',
    'updated_at' => '2025-05-21 09:43:30',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 5,
    'type' => 'regulization',
    'regulization_date' => '2025-05-21',
    'session' => 'FULL DAY',
    'reason' => 'absentee regulization',
    'status' => 'approved',
    'created_at' => '2025-05-27 17:06:17',
    'updated_at' => '2025-05-28 14:15:25',
  ),
  2 => 
  array (
    'id' => 3,
    'user_id' => 5,
    'type' => 'regulization',
    'regulization_date' => '2025-05-22',
    'session' => 'FULL DAY',
    'reason' => 'absentee regulization',
    'status' => 'approved',
    'created_at' => '2025-05-28 14:34:49',
    'updated_at' => '2025-05-28 14:35:33',
  ),
  3 => 
  array (
    'id' => 4,
    'user_id' => 17,
    'type' => 'regulization',
    'regulization_date' => '2025-05-28',
    'session' => 'FULL DAY',
    'reason' => 'absentee regulization',
    'status' => 'approved',
    'created_at' => '2025-05-29 03:10:31',
    'updated_at' => '2025-05-29 03:11:27',
  ),
));
    }
}