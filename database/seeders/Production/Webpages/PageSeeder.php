<?php

namespace Database\Seeders\Production\Webpages;

use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageAuth;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $page_auth = [
            ['id' => 1],
        ];
        include __DIR__.'/../data/data.php';

        PageAuth::insert($page_auth);
        PageHome::insert($page_home);

        PageAbout::insert($page_about);
        PageContact::insert($page_contact);
        PageTnc::insert($page_tnc);
        PagePrivacy::insert($page_privacy);
        PageRefund::insert($page_refund);
    }
}
