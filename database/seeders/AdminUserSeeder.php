<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => (string) config('license.admin_email')],
            [
                'name' => 'Hushmand',
                'password' => (string) config('license.admin_password'),
            ],
        );
    }
}
