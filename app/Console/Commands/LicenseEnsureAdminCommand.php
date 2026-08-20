<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class LicenseEnsureAdminCommand extends Command
{
    protected $signature = 'license:admin:ensure
                            {--email= : Admin email}
                            {--password= : Admin password}
                            {--name=Hushmand : Admin name}';

    protected $description = 'Create or update the License Server portal admin user';

    public function handle(): int
    {
        $email = (string) ($this->option('email') ?: env('LICENSE_ADMIN_EMAIL', 'admin@hushmand.tech'));
        $password = (string) ($this->option('password') ?: env('LICENSE_ADMIN_PASSWORD', ''));
        $name = (string) $this->option('name');

        if ($password === '') {
            $this->error('Set LICENSE_ADMIN_PASSWORD in .env or pass --password.');

            return self::FAILURE;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = $name;
        $user->password = Hash::make($password);
        $user->save();

        $this->info('Portal admin ready: '.$email);

        return self::SUCCESS;
    }
}
