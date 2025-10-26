<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('notifications')->insert(array (
  0 => 
  array (
    'id' => '220772d3-b9d8-422c-81f3-84620b67d9fd',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 8,
    'data' => '{"message":"You have been assigned a new task: set alert","description":"alert message in main project","deadline":"2025-05-22","id":5}',
    'read_at' => NULL,
    'created_at' => '2025-05-21 07:10:31',
    'updated_at' => '2025-05-21 07:10:31',
  ),
  1 => 
  array (
    'id' => '2e4387a0-9b0d-448f-8621-f5696424cf74',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 17,
    'data' => '{"message":"You have been assigned a new task: payslip generate","description":"generate based on number of working days","deadline":"2025-05-29","id":11}',
    'read_at' => NULL,
    'created_at' => '2025-05-28 14:56:57',
    'updated_at' => '2025-05-28 14:56:57',
  ),
  2 => 
  array (
    'id' => '31007e66-4e0e-4d00-97a9-4f6daab88664',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 14,
    'data' => '{"message":"You have been assigned a new task: set email on login","description":"get email alert when user login","deadline":"2025-05-29","id":9}',
    'read_at' => NULL,
    'created_at' => '2025-05-28 13:58:31',
    'updated_at' => '2025-05-28 13:58:31',
  ),
  3 => 
  array (
    'id' => '31e265d0-769b-4f5f-84f9-440961cae0ae',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 7,
    'data' => '{"message":"You have been assigned a new task: fix error","description":"fix the error in the database of students table","deadline":"2025-05-22","id":4}',
    'read_at' => NULL,
    'created_at' => '2025-05-19 06:00:04',
    'updated_at' => '2025-05-19 06:00:04',
  ),
  4 => 
  array (
    'id' => '4bc3b819-2d2d-4cef-84dd-3d548ecfaaa6',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 5,
    'data' => '{"message":"You have been assigned a new task: documentation","description":"give the documentation of the project including dfd and flowchart","deadline":"2025-05-24","id":1}',
    'read_at' => NULL,
    'created_at' => '2025-05-19 05:26:16',
    'updated_at' => '2025-05-19 05:26:16',
  ),
  5 => 
  array (
    'id' => '4c742718-b7f0-4454-83d4-835f03a3392d',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 5,
    'data' => '{"message":"You have been assigned a new task: validation","description":"user registration validation include dob","deadline":"2025-05-20","id":2}',
    'read_at' => NULL,
    'created_at' => '2025-05-19 05:29:02',
    'updated_at' => '2025-05-19 05:29:02',
  ),
  6 => 
  array (
    'id' => '8b1de751-0404-4803-a8f9-7d0eac61ea26',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 13,
    'data' => '{"message":"You have been assigned a new task: set nullable property","description":"add nullable in the validation of image","deadline":"2025-05-28","id":8}',
    'read_at' => NULL,
    'created_at' => '2025-05-27 16:59:01',
    'updated_at' => '2025-05-27 16:59:01',
  ),
  7 => 
  array (
    'id' => '9bf7203d-e280-40e8-aa2b-19d4b8c02969',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 10,
    'data' => '{"message":"You have been assigned a new task: textarea and comment","description":"add textarea and comment in the project c","deadline":"2025-05-23","id":7}',
    'read_at' => NULL,
    'created_at' => '2025-05-22 02:15:32',
    'updated_at' => '2025-05-22 02:15:32',
  ),
  8 => 
  array (
    'id' => 'b5193887-fcbf-414b-86dd-34b7bb30e604',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 6,
    'data' => '{"message":"You have been assigned a new task: dfd","description":"give dfd of the netflix project","deadline":"2025-05-21","id":3}',
    'read_at' => NULL,
    'created_at' => '2025-05-19 05:57:27',
    'updated_at' => '2025-05-19 05:57:27',
  ),
  9 => 
  array (
    'id' => 'cc9260f9-be9d-443a-86f9-42a9ebd10c41',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 9,
    'data' => '{"message":"You have been assigned a new task: validation in tables","description":"do validation in every section","deadline":"2025-05-24","id":6}',
    'read_at' => NULL,
    'created_at' => '2025-05-21 07:18:20',
    'updated_at' => '2025-05-21 07:18:20',
  ),
  10 => 
  array (
    'id' => 'e0bc2df1-6890-40cf-81d3-f8afd0f134b6',
    'type' => 'App\\Notifications\\TaskAssignedNotification',
    'notifiable_type' => 'App\\Models\\User',
    'notifiable_id' => 16,
    'data' => '{"message":"You have been assigned a new task: set email after payslip generate","description":"set email after payslip generate for the user and supervisor","deadline":"2025-05-30","id":10}',
    'read_at' => NULL,
    'created_at' => '2025-05-28 14:29:01',
    'updated_at' => '2025-05-28 14:29:01',
  ),
));
    }
}