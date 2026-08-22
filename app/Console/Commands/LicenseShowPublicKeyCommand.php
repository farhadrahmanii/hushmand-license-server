<?php

namespace App\Console\Commands;

use App\Support\LicenseSigner;
use Illuminate\Console\Command;
use Throwable;

class LicenseShowPublicKeyCommand extends Command
{
    protected $signature = 'license:keys:public';

    protected $description = 'Print the public key for the current LICENSE_SIGNING_SECRET (does not generate a new pair)';

    public function handle(): int
    {
        try {
            $public = LicenseSigner::publicKeyFromSecret((string) config('license.signing_secret'));
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $kid = (string) config('license.key_id', '2026-08');

        $this->warn('This prints the key already on this server. Do not run license:keys:generate on a live portal — that creates a new pair and breaks every ERP.');
        $this->newLine();
        $this->info('ERP .env (public only):');
        $this->line('LICENSE_PUBLIC_KEY_ID='.$kid);
        $this->line('LICENSE_PUBLIC_KEY='.$public);

        return self::SUCCESS;
    }
}
