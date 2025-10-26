<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('leave_types')->insert([
            0 => [
                'id' => 1,
                'type_name' => 'CASUAL LEAVE',
                'type' => 'LEAVE',
                'created_at' => '2025-05-16 19:41:47',
                'updated_at' => '2025-05-16 19:41:47',
            ],
            1 => [
                'id' => 2,
                'type_name' => 'SICK LEAVE',
                'type' => 'LEAVE',
                'created_at' => '2025-05-15 19:42:21',
                'updated_at' => '2025-05-16 19:42:21',
            ],
            2 => [
                'id' => 3,
                'type_name' => 'EARNED LEAVE',
                'type' => 'LEAVE',
                'created_at' => '2025-05-15 19:42:53',
                'updated_at' => '2025-05-16 19:42:53',
            ],
            3 => [
                'id' => 4,
                'type_name' => 'LOSS OF PAY',
                'type' => 'LEAVE',
                'created_at' => '2025-05-15 19:43:21',
                'updated_at' => '2025-05-16 19:43:21',
            ],
            4 => [
                'id' => 5,
                'type_name' => 'WORK FROM HOME',
                'type' => 'WFH',
                'created_at' => '2025-05-15 19:43:41',
                'updated_at' => '2025-05-16 19:43:41',
            ],
            5 => [
                'id' => 6,
                'type_name' => 'PR',
                'type' => 'ATTENDENCE',
                'created_at' => '2025-05-16 20:21:37',
                'updated_at' => '2025-05-16 20:21:37',
            ],
            6 => [
                'id' => 7,
                'type_name' => 'AB',
                'type' => 'ATTENDENCE',
                'created_at' => '2025-05-16 20:22:20',
                'updated_at' => '2025-05-16 20:22:20',
            ],
            7 => [
                'id' => 8,
                'type_name' => 'PR|AB',
                'type' => 'ATTENDENCE',
                'created_at' => '2025-05-16 20:22:54',
                'updated_at' => '2025-05-16 20:22:54',
            ],
            8 => [
                'id' => 9,
                'type_name' => 'RA',
                'type' => 'REGULIZATION',
                'created_at' => '2025-05-16 20:23:24',
                'updated_at' => '2025-05-16 20:23:24',
            ],
            9 => [
                'id' => 10,
                'type_name' => 'extras',
                'type' => null,
                'created_at' => '2025-05-25 05:45:23',
                'updated_at' => '2025-05-25 05:45:23',
            ],
        ]);
    }
}
