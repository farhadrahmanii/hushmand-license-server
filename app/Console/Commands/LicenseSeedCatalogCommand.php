<?php

namespace App\Console\Commands;

use Database\Seeders\LicenseCatalogSeeder;
use Illuminate\Console\Command;

class LicenseSeedCatalogCommand extends Command
{
    protected $signature = 'license:catalog:seed';

    protected $description = 'Seed Hushmand ERP product, features, and default plans';

    public function handle(): int
    {
        $this->call(LicenseCatalogSeeder::class);

        $this->info('Catalog seeded.');

        return self::SUCCESS;
    }
}
