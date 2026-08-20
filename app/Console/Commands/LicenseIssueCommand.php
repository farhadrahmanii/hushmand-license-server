<?php

namespace App\Console\Commands;

use App\Services\LicenseIssuer;
use Illuminate\Console\Command;
use InvalidArgumentException;

class LicenseIssueCommand extends Command
{
    protected $signature = 'license:issue
                            {--customer= : Customer name}
                            {--email= : Customer email}
                            {--plan=enterprise : Plan slug}';

    protected $description = 'Create a customer license and print the key once';

    public function handle(LicenseIssuer $issuer): int
    {
        $name = (string) $this->option('customer');
        $email = (string) $this->option('email');
        $planSlug = (string) $this->option('plan');

        if ($name === '' || $email === '') {
            $this->error('--customer and --email are required.');

            return self::FAILURE;
        }

        try {
            $issued = $issuer->issue($name, $email, $planSlug);
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->warn('Save this key now. It will not be shown again.');
        $this->line($issued['raw_key']);
        $this->line('Prefix: '.$issued['license']->key_prefix);
        $this->line('UUID: '.$issued['license']->uuid);

        return self::SUCCESS;
    }
}
