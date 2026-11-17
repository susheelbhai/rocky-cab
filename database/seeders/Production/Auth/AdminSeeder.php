<?php

namespace Database\Seeders\Production\Auth;

use App\Models\Auth\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Admin::insert($admins);
    }
}
