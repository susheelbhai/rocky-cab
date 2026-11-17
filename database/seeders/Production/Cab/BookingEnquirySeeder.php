<?php

namespace Database\Seeders\Production\Cab;

use App\Models\Cab\BookingEnquiry;
use Illuminate\Database\Seeder;

class BookingEnquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        BookingEnquiry::insert($cab_booking_enquiries);
    }
}
