<?php

namespace Database\Seeders\Testing\Dashboard;

use App\Models\Dashboard\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        include __DIR__.'/../data/data.php';
        Setting::insert($settings);
    }
}
