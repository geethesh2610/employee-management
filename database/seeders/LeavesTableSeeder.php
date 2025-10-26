<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeavesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('leaves')->insert([
            [
                'id' => 3,
                'user_id' => 7,
                'from_date' => '2025-06-05',
                'to_date' => '2025-06-06',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'vacation',
                'remarks' => 'vac',
                'status_id' => 1,
                'status' => '1',
                'leave_type_id' => 3,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-19 11:46:04',
                'updated_at' => '2025-05-19 11:47:08',
            ],
            [
                'id' => 4,
                'user_id' => 3,
                'from_date' => '2025-05-23',
                'to_date' => '2025-05-24',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'family',
                'remarks' => 'hospital caSE',
                'status_id' => 3,
                'status' => null,
                'leave_type_id' => 1,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-21 02:36:49',
                'updated_at' => '2025-05-21 02:36:49',
            ],
            [
                'id' => 5,
                'user_id' => 6,
                'from_date' => '2025-05-28',
                'to_date' => '2025-05-29',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'personal',
                'remarks' => 'drive',
                'status_id' => 1,
                'status' => '1',
                'leave_type_id' => 3,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-21 02:43:38',
                'updated_at' => '2025-05-21 06:59:34',
            ],
            [
                'id' => 6,
                'user_id' => 9,
                'from_date' => '2025-05-22',
                'to_date' => '2025-05-23',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'illness',
                'remarks' => 'fever',
                'status_id' => 1,
                'status' => '1',
                'leave_type_id' => 2,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-21 07:19:29',
                'updated_at' => '2025-05-21 07:20:59',
            ],
            [
                'id' => 7,
                'user_id' => 13,
                'from_date' => '2025-05-28',
                'to_date' => '2025-05-29',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'personal',
                'remarks' => 'please',
                'status_id' => 1,
                'status' => null,
                'leave_type_id' => 3,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-27 17:03:00',
                'updated_at' => '2025-05-27 17:04:27',
            ],
            [
                'id' => 8,
                'user_id' => 14,
                'from_date' => '2025-05-29',
                'to_date' => '2025-05-29',
                'section_id' => 1,
                'total' => '1',
                'reason' => 'personal',
                'remarks' => 'hospital case',
                'status_id' => 2,
                'status' => null,
                'leave_type_id' => 1,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-28 13:55:10',
                'updated_at' => '2025-05-28 14:15:03',
            ],
            [
                'id' => 9,
                'user_id' => 16,
                'from_date' => '2025-05-29',
                'to_date' => '2025-05-30',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'personal',
                'remarks' => 'hospital case',
                'status_id' => 1,
                'status' => null,
                'leave_type_id' => 1,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-28 14:25:17',
                'updated_at' => '2025-05-28 14:27:24',
            ],
            [
                'id' => 10,
                'user_id' => 17,
                'from_date' => '2025-05-29',
                'to_date' => '2025-05-30',
                'section_id' => 1,
                'total' => '2',
                'reason' => 'personal',
                'remarks' => 'vaccation',
                'status_id' => 1,
                'status' => null,
                'leave_type_id' => 1,
                'session' => '2025', // ✅ added
                'created_at' => '2025-05-28 15:00:28',
                'updated_at' => '2025-05-29 03:11:16',
            ],
        ]);
    }
}
