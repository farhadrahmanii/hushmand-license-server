<?php

namespace App\Console\Commands;

use App\Support\LicenseSigner;
use Illuminate\Console\Command;

class LicenseGenerateKeysCommand extends Command
{
    protected $signature = 'license:keys:generate';

    protected $description = 'Generate an Ed25519 signing key pair (print public key for ERP)';

    public function handle(): int
    {
        [$secret, $public] = LicenseSigner::generateKeyPair();

        $this->warn('Put LICENSE_SIGNING_SECRET in this server .env only. Never commit it. Never put it on the ERP.');
        $this->warn('If this portal already has a secret, stop. Use php artisan license:keys:public instead — generate creates a new pair and breaks existing ERPs.');
        $this->newLine();
        $this->line('LICENSE_SIGNING_KEY_ID=2026-08');
        $this->line('LICENSE_SIGNING_SECRET='.$secret);
        $this->newLine();
        $this->info('ERP .env (public only):');
        $this->line('LICENSE_PUBLIC_KEY_ID=2026-08');
        $this->line('LICENSE_PUBLIC_KEY='.$public);

        return self::SUCCESS;
    }
}
