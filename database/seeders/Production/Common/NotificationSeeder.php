<?php

namespace Database\Seeders\Production\Common;

use Illuminate\Database\Seeder;
use Illuminate\Notifications\DatabaseNotification;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        DatabaseNotification::insert($notifications);
    }
}
