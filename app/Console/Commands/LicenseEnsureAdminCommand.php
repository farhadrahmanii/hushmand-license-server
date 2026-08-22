<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class LicenseEnsureAdminCommand extends Command
{
    protected $signature = 'license:admin:ensure
                            {--email= : Admin email}
                            {--password= : Admin password}
                            {--name=Hushmand : Admin name}';

    protected $description = 'Create or update the License Server portal admin user';

    public function handle(): int
    {
        $email = (string) ($this->option('email') ?: config('license.admin_email'));
        $password = (string) ($this->option('password') ?: config('license.admin_password'));
        $name = (string) $this->option('name');

        if ($password === '') {
            $this->error('Set LICENSE_ADMIN_PASSWORD in .env or pass --password.');

            return self::FAILURE;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
            ],
        );

        $this->info('Portal admin ready: '.$email);

        return self::SUCCESS;
    }
}
