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
        $this->call([
            UsersSeeder::class,
            EmailDomainRuleSeeder::class,
            PermissionSeeder::class,
            TeacherSeeder::class,
            ClassSeeder::class,
            SubjectSeeder::class,
            AssessmentTypeSeeder::class,
            StudentSeeder::class,
            SubjectTermSeeder::class,
        ]);
    }
}
