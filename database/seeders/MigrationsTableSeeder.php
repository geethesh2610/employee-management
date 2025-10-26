<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrationsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('migrations')->insert(array (
  0 => 
  array (
    'id' => 1,
    'migration' => '0001_01_01_000000_create_users_table',
    'batch' => 1,
  ),
  1 => 
  array (
    'id' => 2,
    'migration' => '0001_01_01_000001_create_cache_table',
    'batch' => 1,
  ),
  2 => 
  array (
    'id' => 3,
    'migration' => '0001_01_01_000002_create_jobs_table',
    'batch' => 1,
  ),
  3 => 
  array (
    'id' => 4,
    'migration' => '2025_03_13_053547_create_permission_tables',
    'batch' => 1,
  ),
  4 => 
  array (
    'id' => 5,
    'migration' => '2025_03_20_092154_create_managers_table',
    'batch' => 2,
  ),
  5 => 
  array (
    'id' => 6,
    'migration' => '2025_03_24_040902_create_attendences_table',
    'batch' => 2,
  ),
  6 => 
  array (
    'id' => 7,
    'migration' => '2025_03_25_090632_create_leaves_table',
    'batch' => 2,
  ),
  7 => 
  array (
    'id' => 8,
    'migration' => '2025_03_26_091744_create_workfromhomes_table',
    'batch' => 2,
  ),
  8 => 
  array (
    'id' => 9,
    'migration' => '2025_03_26_112039_create_regulizations_table',
    'batch' => 2,
  ),
  9 => 
  array (
    'id' => 10,
    'migration' => '2025_03_28_052435_create_user_leaves_table',
    'batch' => 2,
  ),
  10 => 
  array (
    'id' => 11,
    'migration' => '2025_04_01_071006_create_tasks_table',
    'batch' => 2,
  ),
  11 => 
  array (
    'id' => 12,
    'migration' => '2025_04_02_055120_create_comments_table',
    'batch' => 2,
  ),
  12 => 
  array (
    'id' => 13,
    'migration' => '2025_04_03_054905_create_departments_table',
    'batch' => 2,
  ),
  13 => 
  array (
    'id' => 14,
    'migration' => '2025_04_03_071904_create_genders_table',
    'batch' => 2,
  ),
  14 => 
  array (
    'id' => 15,
    'migration' => '2025_04_03_095908_remove_apply_date_and_supervisor_from_leaves_table',
    'batch' => 2,
  ),
  15 => 
  array (
    'id' => 16,
    'migration' => '2025_04_03_104327_remove_apply_date_and_supervisor_from_workfromhomes_table',
    'batch' => 2,
  ),
  16 => 
  array (
    'id' => 17,
    'migration' => '2025_04_03_104544_remove_apply_date_and_supervisor_from_regulizations_table',
    'batch' => 2,
  ),
  17 => 
  array (
    'id' => 18,
    'migration' => '2025_04_03_115539_create_leave_types_table',
    'batch' => 2,
  ),
  18 => 
  array (
    'id' => 19,
    'migration' => '2025_04_04_042025_alter_leaves_add_foreign_key_to_type_column',
    'batch' => 2,
  ),
  19 => 
  array (
    'id' => 20,
    'migration' => '2025_04_04_061018_add_column_to_leave_types_table',
    'batch' => 2,
  ),
  20 => 
  array (
    'id' => 21,
    'migration' => '2025_04_04_064431_alter_workfromhomes_add_foreign_key_to_type_column',
    'batch' => 2,
  ),
  21 => 
  array (
    'id' => 22,
    'migration' => '2025_04_04_085345_update_attendance_status_to_foreign_key',
    'batch' => 2,
  ),
  22 => 
  array (
    'id' => 23,
    'migration' => '2025_04_08_095627_add_parent_id_to_comments_table',
    'batch' => 2,
  ),
  23 => 
  array (
    'id' => 24,
    'migration' => '2025_04_09_070158_create_statuses_table',
    'batch' => 2,
  ),
  24 => 
  array (
    'id' => 25,
    'migration' => '2025_04_09_102425_update_status_columns_in_leaves_table',
    'batch' => 3,
  ),
  25 => 
  array (
    'id' => 26,
    'migration' => '2025_04_10_044818_create_sections_table',
    'batch' => 3,
  ),
  26 => 
  array (
    'id' => 27,
    'migration' => '2025_04_10_085007_update_status_columns_in_workfromhomes_table',
    'batch' => 3,
  ),
  27 => 
  array (
    'id' => 28,
    'migration' => '2025_04_29_034319_add_column_to_managers__table',
    'batch' => 3,
  ),
  28 => 
  array (
    'id' => 29,
    'migration' => '2025_05_02_065845_create_personal_access_tokens_table',
    'batch' => 3,
  ),
  29 => 
  array (
    'id' => 30,
    'migration' => '2025_05_05_103318_create_notifications_table',
    'batch' => 3,
  ),
  30 => 
  array (
    'id' => 31,
    'migration' => '2025_05_08_041221_create_salaryes_table',
    'batch' => 3,
  ),
  31 => 
  array (
    'id' => 32,
    'migration' => '2025_05_19_045227_add_photo_to_managers_table',
    'batch' => 4,
  ),
  32 => 
  array (
    'id' => 33,
    'migration' => '2025_05_19_102831_update_workfromhomes_table',
    'batch' => 5,
  ),
  33 => 
  array (
    'id' => 34,
    'migration' => '2025_05_19_111015_drop_session_from_leaves_table',
    'batch' => 6,
  ),
));
    }
}