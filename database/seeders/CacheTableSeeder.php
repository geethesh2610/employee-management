<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CacheTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('cache')->insert(array (
  0 => 
  array (
    'key' => 'laravel_cache_employee@gmail.com|127.0.0.1',
    'value' => 'i:2;',
    'expiration' => 1748488146,
  ),
  1 => 
  array (
    'key' => 'laravel_cache_employee@gmail.com|127.0.0.1:timer',
    'value' => 'i:1748488146;',
    'expiration' => 1748488146,
  ),
  2 => 
  array (
    'key' => 'laravel_cache_jo@gmail.com|127.0.0.1',
    'value' => 'i:1;',
    'expiration' => 1747649893,
  ),
  3 => 
  array (
    'key' => 'laravel_cache_jo@gmail.com|127.0.0.1:timer',
    'value' => 'i:1747649893;',
    'expiration' => 1747649893,
  ),
  4 => 
  array (
    'key' => 'laravel_cache_shan@gmail.com|127.0.0.1',
    'value' => 'i:1;',
    'expiration' => 1748152084,
  ),
  5 => 
  array (
    'key' => 'laravel_cache_shan@gmail.com|127.0.0.1:timer',
    'value' => 'i:1748152084;',
    'expiration' => 1748152084,
  ),
  6 => 
  array (
    'key' => 'laravel_cache_spatie.permission.cache',
    'value' => 'a:3:{s:5:"alias";a:4:{s:1:"a";s:2:"id";s:1:"b";s:4:"name";s:1:"c";s:10:"guard_name";s:1:"r";s:5:"roles";}s:11:"permissions";a:23:{i:0;a:4:{s:1:"a";i:1;s:1:"b";s:17:"create permission";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:1;a:4:{s:1:"a";i:2;s:1:"b";s:15:"view permission";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:2;a:4:{s:1:"a";i:3;s:1:"b";s:15:"edit permission";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:3;a:4:{s:1:"a";i:4;s:1:"b";s:17:"delete permission";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:4;a:4:{s:1:"a";i:5;s:1:"b";s:9:"view role";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:5;a:4:{s:1:"a";i:6;s:1:"b";s:9:"edit role";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:6;a:4:{s:1:"a";i:7;s:1:"b";s:11:"create role";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:7;a:4:{s:1:"a";i:8;s:1:"b";s:11:"delete role";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:8;a:4:{s:1:"a";i:9;s:1:"b";s:11:"create user";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:9;a:4:{s:1:"a";i:10;s:1:"b";s:9:"view user";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:10;a:4:{s:1:"a";i:11;s:1:"b";s:9:"edit user";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:11;a:4:{s:1:"a";i:12;s:1:"b";s:11:"delete user";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:12;a:4:{s:1:"a";i:13;s:1:"b";s:19:"update user biodata";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:13;a:4:{s:1:"a";i:14;s:1:"b";s:14:"add user leave";s:1:"c";s:3:"web";s:1:"r";a:2:{i:0;i:1;i:1;i:3;}}i:14;a:4:{s:1:"a";i:15;s:1:"b";s:9:"team list";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:15;a:4:{s:1:"a";i:16;s:1:"b";s:12:"team request";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:16;a:4:{s:1:"a";i:17;s:1:"b";s:5:"basic";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:2;i:2;i:4;}}i:17;a:4:{s:1:"a";i:18;s:1:"b";s:11:"create task";s:1:"c";s:3:"web";s:1:"r";a:3:{i:0;i:1;i:1;i:3;i:2;i:4;}}i:18;a:4:{s:1:"a";i:19;s:1:"b";s:9:"user task";s:1:"c";s:3:"web";s:1:"r";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:19;a:4:{s:1:"a";i:20;s:1:"b";s:17:"create department";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:20;a:4:{s:1:"a";i:21;s:1:"b";s:14:"add leave type";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:21;a:4:{s:1:"a";i:22;s:1:"b";s:13:"all_attendece";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}i:22;a:4:{s:1:"a";i:23;s:1:"b";s:10:"all_employ";s:1:"c";s:3:"web";s:1:"r";a:1:{i:0;i:1;}}}s:5:"roles";a:4:{i:0;a:3:{s:1:"a";i:1;s:1:"b";s:11:"super admin";s:1:"c";s:3:"web";}i:1;a:3:{s:1:"a";i:3;s:1:"b";s:7:"manager";s:1:"c";s:3:"web";}i:2;a:3:{s:1:"a";i:4;s:1:"b";s:14:"senior manager";s:1:"c";s:3:"web";}i:3;a:3:{s:1:"a";i:2;s:1:"b";s:6:"employ";s:1:"c";s:3:"web";}}}',
    'expiration' => 1750325367,
  ),
  7 => 
  array (
    'key' => 'laravel_cache_superadmin@gmail.com|127.0.0.1',
    'value' => 'i:1;',
    'expiration' => 1761474124,
  ),
  8 => 
  array (
    'key' => 'laravel_cache_superadmin@gmail.com|127.0.0.1:timer',
    'value' => 'i:1761474124;',
    'expiration' => 1761474124,
  ),
));
    }
}