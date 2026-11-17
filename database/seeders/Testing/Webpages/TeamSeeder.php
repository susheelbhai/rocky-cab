<?php

namespace Database\Seeders\Testing\Webpages;

use App\Models\Webpages\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        include __DIR__.'/../data/data.php';
        Team::insert($team);

    }
}
