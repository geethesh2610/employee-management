<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('comments')->insert([
            0 => [
                'id' => 1,
                'parent_id' => null,
                'user_id' => 3,
                'task_id' => 3,
                'comment' => 'please contact me',
                'created_at' => '2025-05-19 05:58:04',
                'updated_at' => '2025-05-19 05:58:04',
            ],
            1 => [
                'id' => 2,
                'parent_id' => null,
                'user_id' => 3,
                'task_id' => 4,
                'comment' => 'joe please complete the error and show me the final  report',
                'created_at' => '2025-05-19 06:00:52',
                'updated_at' => '2025-05-19 06:00:52',
            ],
            2 => [
                'id' => 3,
                'parent_id' => 2,
                'user_id' => 7,
                'task_id' => 4,
                'comment' => 'ok sir',
                'created_at' => '2025-05-19 06:01:40',
                'updated_at' => '2025-05-19 06:01:40',
            ],
            3 => [
                'id' => 4,
                'parent_id' => 1,
                'user_id' => 6,
                'task_id' => 3,
                'comment' => 'of course',
                'created_at' => '2025-05-19 06:15:43',
                'updated_at' => '2025-05-19 06:15:43',
            ],
            4 => [
                'id' => 5,
                'parent_id' => 3,
                'user_id' => 6,
                'task_id' => 4,
                'comment' => 'hey joe i want to complete dfd so please share me the final report',
                'created_at' => '2025-05-19 06:16:48',
                'updated_at' => '2025-05-19 06:16:48',
            ],
            5 => [
                'id' => 6,
                'parent_id' => null,
                'user_id' => 3,
                'task_id' => 5,
                'comment' => 'also dm after it done',
                'created_at' => '2025-05-21 07:11:55',
                'updated_at' => '2025-05-21 07:11:55',
            ],
            6 => [
                'id' => 7,
                'parent_id' => 6,
                'user_id' => 1,
                'task_id' => 5,
                'comment' => 'ok',
                'created_at' => '2025-05-21 07:16:03',
                'updated_at' => '2025-05-21 07:16:03',
            ],
            7 => [
                'id' => 8,
                'parent_id' => null,
                'user_id' => 9,
                'task_id' => 6,
                'comment' => 'ok',
                'created_at' => '2025-05-21 07:18:56',
                'updated_at' => '2025-05-21 07:18:56',
            ],
            8 => [
                'id' => 9,
                'parent_id' => 7,
                'user_id' => 6,
                'task_id' => 5,
                'comment' => 'good',
                'created_at' => '2025-05-27 09:48:09',
                'updated_at' => '2025-05-27 09:48:31',
            ],
            9 => [
                'id' => 10,
                'parent_id' => null,
                'user_id' => 3,
                'task_id' => 8,
                'comment' => 'response',
                'created_at' => '2025-05-27 16:59:26',
                'updated_at' => '2025-05-27 16:59:26',
            ],
            10 => [
                'id' => 11,
                'parent_id' => 10,
                'user_id' => 13,
                'task_id' => 8,
                'comment' => 'what sir?',
                'created_at' => '2025-05-27 17:02:03',
                'updated_at' => '2025-05-27 17:02:03',
            ],
            11 => [
                'id' => 12,
                'parent_id' => null,
                'user_id' => 3,
                'task_id' => 9,
                'comment' => 'hey',
                'created_at' => '2025-05-28 13:58:59',
                'updated_at' => '2025-05-28 13:58:59',
            ],
            12 => [
                'id' => 13,
                'parent_id' => 12,
                'user_id' => 14,
                'task_id' => 9,
                'comment' => 'ok sir',
                'created_at' => '2025-05-28 14:16:10',
                'updated_at' => '2025-05-28 14:16:10',
            ],
            13 => [
                'id' => 14,
                'parent_id' => null,
                'user_id' => 16,
                'task_id' => 10,
                'comment' => 'okk sir',
                'created_at' => '2025-05-28 14:32:30',
                'updated_at' => '2025-05-28 14:32:30',
            ],
            14 => [
                'id' => 15,
                'parent_id' => null,
                'user_id' => 18,
                'task_id' => 11,
                'comment' => 'kindly contact me',
                'created_at' => '2025-05-28 14:57:17',
                'updated_at' => '2025-05-28 14:57:17',
            ],
            15 => [
                'id' => 16,
                'parent_id' => 15,
                'user_id' => 17,
                'task_id' => 11,
                'comment' => 'okk sirr',
                'created_at' => '2025-05-28 14:59:34',
                'updated_at' => '2025-05-28 14:59:34',
            ],
        ]);
    }
}
