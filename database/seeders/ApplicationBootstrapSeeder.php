<?php

namespace Database\Seeders;

use App\Support\EnvFile;
use App\Support\LicenseDefaults;
use App\Support\LicenseSigner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class ApplicationBootstrapSeeder extends Seeder
{
    public function run(): void
    {
        if (! is_file(EnvFile::path())) {
            $this->command?->warn('.env file missing; skipping environment bootstrap.');

            return;
        }

        if (EnvFile::get('APP_KEY') === null || EnvFile::get('APP_KEY') === '') {
            Artisan::call('key:generate', ['--force' => true]);
        }

        EnvFile::set('LICENSE_ADMIN_EMAIL', LicenseDefaults::ADMIN_EMAIL);
        EnvFile::set('LICENSE_ADMIN_PASSWORD', LicenseDefaults::ADMIN_PASSWORD);
        EnvFile::ensure('LICENSE_SIGNING_KEY_ID', LicenseDefaults::SIGNING_KEY_ID);

        if (EnvFile::get('LICENSE_SIGNING_SECRET') === null || EnvFile::get('LICENSE_SIGNING_SECRET') === '') {
            [$secret] = LicenseSigner::generateKeyPair();
            EnvFile::set('LICENSE_SIGNING_SECRET', $secret);
            $this->command?->info('Generated LICENSE_SIGNING_SECRET in .env.');
            $this->command?->warn('Run php artisan license:keys:public and copy the public key to your ERP.');
        }

        if (app()->configurationIsCached()) {
            Artisan::call('config:clear');
        }

        $this->refreshLicenseConfig();

        $this->command?->info('Environment bootstrap complete.');
    }

    private function refreshLicenseConfig(): void
    {
        config([
            'license.admin_email' => LicenseDefaults::ADMIN_EMAIL,
            'license.admin_password' => LicenseDefaults::ADMIN_PASSWORD,
            'license.key_id' => EnvFile::get('LICENSE_SIGNING_KEY_ID') ?: LicenseDefaults::SIGNING_KEY_ID,
            'license.signing_secret' => EnvFile::get('LICENSE_SIGNING_SECRET') ?: '',
        ]);
    }
}
