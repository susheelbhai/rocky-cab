<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\UserQueryStatus;
use Illuminate\Database\Seeder;

class UserQueryStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        UserQueryStatus::insert($user_query_statuses);
    }
}
