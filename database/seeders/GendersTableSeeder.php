<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GendersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('genders')->insert(array (
  0 => 
  array (
    'id' => 1,
    'gender_name' => 'MALE',
    'created_at' => '2025-05-16 20:26:31',
    'updated_at' => '2025-05-16 20:26:31',
  ),
  1 => 
  array (
    'id' => 2,
    'gender_name' => 'FEMALE',
    'created_at' => '2025-05-16 20:26:31',
    'updated_at' => '2025-05-16 20:26:31',
  ),
));
    }
}