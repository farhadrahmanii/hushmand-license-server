<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\EnvFile;
use App\Support\LicenseDefaults;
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
        $email = (string) ($this->option('email') ?: LicenseDefaults::ADMIN_EMAIL);
        $password = (string) ($this->option('password') ?: LicenseDefaults::ADMIN_PASSWORD);
        $name = (string) $this->option('name');

        if ($password === '') {
            $this->error('Set LICENSE_ADMIN_PASSWORD in .env or pass --password.');

            return self::FAILURE;
        }

        EnvFile::set('LICENSE_ADMIN_EMAIL', $email);
        EnvFile::set('LICENSE_ADMIN_PASSWORD', $password);

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = $password;
        $user->save();

        $this->info('Portal admin ready: '.$email);

        return self::SUCCESS;
    }
}
