<?php

namespace Database\Seeders\Production\Common;

use App\Models\Common\State;
use Illuminate\Database\Seeder;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        State::insert($states);
    }
}
