<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 👇 Call all individual seeders in correct order
        $this->call([
            CacheTableSeeder::class,
            UsersTableSeeder::class,
            TasksTableSeeder::class,
            DepartmentsTableSeeder::class,
            CommentsTableSeeder::class,
            GendersTableSeeder::class,
            JobsTableSeeder::class,
            SectionsTableSeeder::class,
            LeaveTypesTableSeeder::class,
            StatusesTableSeeder::class,
            LeavesTableSeeder::class,
            ManagersTableSeeder::class,
            RolesTableSeeder::class,
            ModelHasRolesTableSeeder::class,
            NotificationsTableSeeder::class,
            PermissionsTableSeeder::class,
            RegulizationsTableSeeder::class,
            RoleHasPermissionsTableSeeder::class,
            SessionsTableSeeder::class,
            UserLeavesTableSeeder::class,
            WorkfromhomesTableSeeder::class,
            AttendencesTableSeeder::class,
            // 👇 Add MasterDataSeeder if you want all-in-one seed too
            // MasterDataSeeder::class,
        ]);
    }
}
