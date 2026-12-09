<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create the panel administrator.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@tmcgulberg.com')],
            [
                'name' => 'TMC Gulberg Admin',
                'password' => env('ADMIN_PASSWORD', 'password'),
            ]
        );
    }
}
