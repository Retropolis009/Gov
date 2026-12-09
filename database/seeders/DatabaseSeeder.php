<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the database with the departments, union committees,
     * sample updates, a demo complaint and the admin account.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            CategorySeeder::class,
            UnionCommitteeSeeder::class,
            UpdateSeeder::class,
            ComplaintSeeder::class,
        ]);
    }
}
