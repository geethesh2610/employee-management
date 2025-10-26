<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TasksTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('tasks')->insert(array (
  0 => 
  array (
    'id' => 1,
    'user_id' => 5,
    'task_name' => 'documentation',
    'task_description' => 'give the documentation of the project including dfd and flowchart',
    'task_deadline' => '2025-05-24',
    'estimated_time' => 100,
    'task_dependencies' => NULL,
    'status' => 'new',
    'created_at' => '2025-05-19 05:26:15',
    'updated_at' => '2025-05-19 05:26:15',
  ),
  1 => 
  array (
    'id' => 2,
    'user_id' => 5,
    'task_name' => 'validation',
    'task_description' => 'user registration validation include dob',
    'task_deadline' => '2025-05-20',
    'estimated_time' => 10,
    'task_dependencies' => '1',
    'status' => 'new',
    'created_at' => '2025-05-19 05:29:02',
    'updated_at' => '2025-05-19 05:29:02',
  ),
  2 => 
  array (
    'id' => 3,
    'user_id' => 6,
    'task_name' => 'dfd',
    'task_description' => 'give dfd of the netflix project',
    'task_deadline' => '2025-05-21',
    'estimated_time' => 20,
    'task_dependencies' => NULL,
    'status' => 'new',
    'created_at' => '2025-05-19 05:57:27',
    'updated_at' => '2025-05-19 05:57:27',
  ),
  3 => 
  array (
    'id' => 4,
    'user_id' => 7,
    'task_name' => 'fix error',
    'task_description' => 'fix the error in the database of students table',
    'task_deadline' => '2025-05-22',
    'estimated_time' => 30,
    'task_dependencies' => NULL,
    'status' => 'new',
    'created_at' => '2025-05-19 06:00:04',
    'updated_at' => '2025-05-19 06:00:04',
  ),
  4 => 
  array (
    'id' => 5,
    'user_id' => 8,
    'task_name' => 'set alert',
    'task_description' => 'alert message in main project',
    'task_deadline' => '2025-05-22',
    'estimated_time' => 10,
    'task_dependencies' => '1',
    'status' => 'new',
    'created_at' => '2025-05-21 07:10:30',
    'updated_at' => '2025-05-21 07:10:30',
  ),
  5 => 
  array (
    'id' => 6,
    'user_id' => 9,
    'task_name' => 'validation in tables',
    'task_description' => 'do validation in every section',
    'task_deadline' => '2025-05-24',
    'estimated_time' => 30,
    'task_dependencies' => '1',
    'status' => 'new',
    'created_at' => '2025-05-21 07:18:20',
    'updated_at' => '2025-05-21 07:18:20',
  ),
  6 => 
  array (
    'id' => 7,
    'user_id' => 10,
    'task_name' => 'textarea and comment',
    'task_description' => 'add textarea and comment in the project c',
    'task_deadline' => '2025-05-23',
    'estimated_time' => 20,
    'task_dependencies' => NULL,
    'status' => 'new',
    'created_at' => '2025-05-22 02:15:32',
    'updated_at' => '2025-05-22 02:15:32',
  ),
  7 => 
  array (
    'id' => 8,
    'user_id' => 13,
    'task_name' => 'set nullable property',
    'task_description' => 'add nullable in the validation of image',
    'task_deadline' => '2025-05-28',
    'estimated_time' => 5,
    'task_dependencies' => '3',
    'status' => 'new',
    'created_at' => '2025-05-27 16:59:00',
    'updated_at' => '2025-05-27 16:59:00',
  ),
  8 => 
  array (
    'id' => 9,
    'user_id' => 14,
    'task_name' => 'set email on login',
    'task_description' => 'get email alert when user login',
    'task_deadline' => '2025-05-29',
    'estimated_time' => 6,
    'task_dependencies' => '2',
    'status' => 'new',
    'created_at' => '2025-05-28 13:58:31',
    'updated_at' => '2025-05-28 13:58:31',
  ),
  9 => 
  array (
    'id' => 10,
    'user_id' => 16,
    'task_name' => 'set email after payslip generate',
    'task_description' => 'set email after payslip generate for the user and supervisor',
    'task_deadline' => '2025-05-30',
    'estimated_time' => 10,
    'task_dependencies' => '9',
    'status' => 'new',
    'created_at' => '2025-05-28 14:29:01',
    'updated_at' => '2025-05-28 14:29:01',
  ),
  10 => 
  array (
    'id' => 11,
    'user_id' => 17,
    'task_name' => 'payslip generate',
    'task_description' => 'generate based on number of working days',
    'task_deadline' => '2025-05-29',
    'estimated_time' => 6,
    'task_dependencies' => '1',
    'status' => 'new',
    'created_at' => '2025-05-28 14:56:57',
    'updated_at' => '2025-05-28 14:56:57',
  ),
));
    }
}