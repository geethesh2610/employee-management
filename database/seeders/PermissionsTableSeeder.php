<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('permissions')->insert(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'create permission',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:40:46',
    'updated_at' => '2025-05-13 14:40:46',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'view permission',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:53:27',
    'updated_at' => '2025-05-13 14:53:27',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'edit permission',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:53:46',
    'updated_at' => '2025-05-13 14:53:46',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'delete permission',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:53:55',
    'updated_at' => '2025-05-13 14:53:55',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'view role',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:54:13',
    'updated_at' => '2025-05-13 14:54:13',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'edit role',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:54:23',
    'updated_at' => '2025-05-13 14:54:23',
  ),
  6 => 
  array (
    'id' => 7,
    'name' => 'create role',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:54:36',
    'updated_at' => '2025-05-13 14:54:36',
  ),
  7 => 
  array (
    'id' => 8,
    'name' => 'delete role',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:54:46',
    'updated_at' => '2025-05-13 14:54:46',
  ),
  8 => 
  array (
    'id' => 9,
    'name' => 'create user',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:55:39',
    'updated_at' => '2025-05-13 14:55:39',
  ),
  9 => 
  array (
    'id' => 10,
    'name' => 'view user',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:55:54',
    'updated_at' => '2025-05-13 14:55:54',
  ),
  10 => 
  array (
    'id' => 11,
    'name' => 'edit user',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:56:02',
    'updated_at' => '2025-05-13 14:56:02',
  ),
  11 => 
  array (
    'id' => 12,
    'name' => 'delete user',
    'guard_name' => 'web',
    'created_at' => '2025-05-13 14:56:14',
    'updated_at' => '2025-05-13 14:56:14',
  ),
  12 => 
  array (
    'id' => 13,
    'name' => 'update user biodata',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:10:23',
    'updated_at' => '2025-05-14 05:10:23',
  ),
  13 => 
  array (
    'id' => 14,
    'name' => 'add user leave',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:10:50',
    'updated_at' => '2025-05-14 05:10:50',
  ),
  14 => 
  array (
    'id' => 15,
    'name' => 'team list',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:00',
    'updated_at' => '2025-05-14 05:11:00',
  ),
  15 => 
  array (
    'id' => 16,
    'name' => 'team request',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:10',
    'updated_at' => '2025-05-14 05:11:10',
  ),
  16 => 
  array (
    'id' => 17,
    'name' => 'basic',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:17',
    'updated_at' => '2025-05-14 05:11:17',
  ),
  17 => 
  array (
    'id' => 18,
    'name' => 'create task',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:30',
    'updated_at' => '2025-05-14 05:11:30',
  ),
  18 => 
  array (
    'id' => 19,
    'name' => 'user task',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:39',
    'updated_at' => '2025-05-14 05:11:39',
  ),
  19 => 
  array (
    'id' => 20,
    'name' => 'create department',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:11:51',
    'updated_at' => '2025-05-14 05:11:51',
  ),
  20 => 
  array (
    'id' => 21,
    'name' => 'add leave type',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:12:00',
    'updated_at' => '2025-05-14 05:12:00',
  ),
  21 => 
  array (
    'id' => 22,
    'name' => 'all_attendece',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:12:30',
    'updated_at' => '2025-05-14 05:12:30',
  ),
  22 => 
  array (
    'id' => 23,
    'name' => 'all_employ',
    'guard_name' => 'web',
    'created_at' => '2025-05-14 05:12:42',
    'updated_at' => '2025-05-14 05:12:42',
  ),
));
    }
}