<?php

namespace Database\Seeders\Production\Common;

use App\Models\Common\MediaExternal;
use App\Models\Common\MediaInternal;
use Illuminate\Database\Seeder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        include __DIR__.'/../data/data.php';
        Media::insert($media);
        MediaExternal::insert($media_external);
        MediaInternal::insert($media_internal);
    }
}
