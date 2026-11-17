<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\DpdpConsentLog;
use Illuminate\Database\Seeder;

class DpdpConsentLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        DpdpConsentLog::insert($dpdp_consent_logs);
    }
}
