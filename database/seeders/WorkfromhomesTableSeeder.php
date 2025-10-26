<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkfromhomesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('workfromhomes')->insert(array (
  0 => 
  array (
    'id' => 9,
    'user_id' => 7,
    'from_date' => '2025-05-20',
    'to_date' => '2025-05-21',
    'section_id' => 1,
    'total' => '2',
    'reason' => 'family',
    'remarks' => 'sitt',
    'status_id' => 1,
    'created_at' => '2025-05-19 16:03:30',
    'updated_at' => '2025-05-21 09:51:15',
    'leave_type_id' => 5,
  ),
  1 => 
  array (
    'id' => 12,
    'user_id' => 7,
    'from_date' => '2025-05-26',
    'to_date' => '2025-05-30',
    'section_id' => 1,
    'total' => '5',
    'reason' => 'personal',
    'remarks' => 'dii',
    'status_id' => 1,
    'created_at' => '2025-05-19 10:44:40',
    'updated_at' => '2025-05-27 16:51:52',
    'leave_type_id' => 5,
  ),
  2 => 
  array (
    'id' => 13,
    'user_id' => 5,
    'from_date' => '2025-05-21',
    'to_date' => '2025-05-24',
    'section_id' => 1,
    'total' => '4',
    'reason' => 'personal',
    'remarks' => 'nothinnn',
    'status_id' => 1,
    'created_at' => '2025-05-19 11:50:08',
    'updated_at' => '2025-05-21 06:59:56',
    'leave_type_id' => 5,
  ),
  3 => 
  array (
    'id' => 14,
    'user_id' => 6,
    'from_date' => '2025-06-02',
    'to_date' => '2025-06-06',
    'section_id' => 1,
    'total' => '5',
    'reason' => 'vacation',
    'remarks' => 'please approve wfh',
    'status_id' => 1,
    'created_at' => '2025-05-21 02:44:25',
    'updated_at' => '2025-05-21 09:56:23',
    'leave_type_id' => 5,
  ),
  4 => 
  array (
    'id' => 15,
    'user_id' => 9,
    'from_date' => '2025-05-27',
    'to_date' => '2025-05-29',
    'section_id' => 1,
    'total' => '3',
    'reason' => 'vacation',
    'remarks' => 'tour',
    'status_id' => 1,
    'created_at' => '2025-05-21 07:19:53',
    'updated_at' => '2025-05-27 17:00:19',
    'leave_type_id' => 5,
  ),
  5 => 
  array (
    'id' => 16,
    'user_id' => 13,
    'from_date' => '2025-06-03',
    'to_date' => '2025-06-06',
    'section_id' => 1,
    'total' => '4',
    'reason' => 'personal',
    'remarks' => 'approve please',
    'status_id' => 1,
    'created_at' => '2025-05-27 17:03:28',
    'updated_at' => '2025-05-27 17:04:37',
    'leave_type_id' => 5,
  ),
  6 => 
  array (
    'id' => 17,
    'user_id' => 14,
    'from_date' => '2025-06-03',
    'to_date' => '2025-06-07',
    'section_id' => 1,
    'total' => '5',
    'reason' => 'vacation',
    'remarks' => 'vaccationn',
    'status_id' => 1,
    'created_at' => '2025-05-28 13:55:32',
    'updated_at' => '2025-05-28 14:15:12',
    'leave_type_id' => 5,
  ),
  7 => 
  array (
    'id' => 18,
    'user_id' => 16,
    'from_date' => '2025-06-02',
    'to_date' => '2025-06-06',
    'section_id' => 1,
    'total' => '5',
    'reason' => 'vacation',
    'remarks' => 'not here',
    'status_id' => 1,
    'created_at' => '2025-05-28 14:25:43',
    'updated_at' => '2025-05-28 14:27:40',
    'leave_type_id' => 5,
  ),
  8 => 
  array (
    'id' => 19,
    'user_id' => 17,
    'from_date' => '2025-06-02',
    'to_date' => '2025-06-06',
    'section_id' => 1,
    'total' => '5',
    'reason' => 'family',
    'remarks' => 'not here',
    'status_id' => 1,
    'created_at' => '2025-05-28 15:00:51',
    'updated_at' => '2025-05-28 15:02:32',
    'leave_type_id' => 5,
  ),
));
    }
}