<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SessionsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('sessions')->insert(array (
  0 => 
  array (
    'id' => '8pVSmxUWJoQkxk7c451o89HdVLNebjE2247wAcWU',
    'user_id' => NULL,
    'ip_address' => '127.0.0.1',
    'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
    'payload' => 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTHM2QUx0UUx4Q2VRY2VUUEk4cXBuV1VES3FOa2lKSUE5MDFKNEZYaiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjI3OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',
    'last_activity' => 1761474064,
  ),
  1 => 
  array (
    'id' => 'lVdHwgRiUI47P7uhjUrEdiWDHI8yOzzjZpVlpgdw',
    'user_id' => 1,
    'ip_address' => '127.0.0.1',
    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 Edg/137.0.0.0',
    'payload' => 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUENyWWFmYURLVHhaQXhKU2Q1eGQ1Y3paRjlEdnI0dVNMTkxoTW9vMSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yb2xlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==',
    'last_activity' => 1750242342,
  ),
));
    }
}