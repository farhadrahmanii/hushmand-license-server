<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\EnvFile;
use App\Support\LicenseDefaults;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = EnvFile::get('LICENSE_ADMIN_EMAIL') ?: LicenseDefaults::ADMIN_EMAIL;
        $password = EnvFile::get('LICENSE_ADMIN_PASSWORD') ?: LicenseDefaults::ADMIN_PASSWORD;

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = 'Hushmand';
        $user->password = $password;
        $user->save();
    }
}
