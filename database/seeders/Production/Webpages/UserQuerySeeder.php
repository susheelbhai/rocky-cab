<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\UserQuery;
use Illuminate\Database\Seeder;

class UserQuerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        include __DIR__.'/../data/data.php';
        UserQuery::insert($user_queries);
    }
}
