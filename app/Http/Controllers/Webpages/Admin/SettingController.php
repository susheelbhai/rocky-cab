<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateGeneralSettingsRequest;
use App\Models\Dashboard\Setting;
use App\Support\PublicFaviconWriter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;

class SettingController extends Controller
{
    private ?Setting $settings = null;

    private function settings(): Setting
    {
        if ($this->settings === null) {
            $this->settings = Setting::firstOrCreate(['id' => 1]);
        }

        return $this->settings;
    }

    public function generalSettings()
    {
        $setting = $this->settings();

        $this->seo(title: 'General Settings — Admin');

        $this->breadcrumbs([['title' => 'Website Settings']]);

        return $this->render('dashboard/admin/settings', compact('setting'));
    }

    public function generalSettingsUpdate(UpdateGeneralSettingsRequest $req, PublicFaviconWriter $faviconWriter): RedirectResponse|JsonResponse
    {
        $setting = Setting::firstOrCreate(['id' => 1]);

        $setting->app_name = $req->app_name;
        $setting->short_description = $req->short_description;
        $setting->address = $req->address;
        $setting->phone = Helper::cleanPhone($req->phone);
        $setting->phone2 = Helper::cleanPhone($req->phone2);
        $setting->email = $req->email;
        $setting->facebook = $req->facebook;
        $setting->instagram = $req->instagram;
        $setting->linkedin = $req->linkedin;
        $setting->twitter = $req->twitter;
        $setting->youtube = $req->youtube;
        $setting->whatsapp = Helper::cleanPhone($req->whatsapp);
        $setting->working_hours = $req->working_hours;
        $setting->save();

        $imageManager = new ImageManager(new GdDriver);
        $publicPath = public_path();

        try {
            if ($req->hasFile('square_dark_logo')) {
                $faviconFile = $req->file('square_dark_logo');

                $faviconWriter->write(
                    $faviconFile->getRealPath(),
                    strtolower($faviconFile->getClientOriginalExtension()),
                    $publicPath,
                );

                $setting->clearMediaCollection('square_dark_logo');
                $setting->addMediaFromRequest('square_dark_logo')->toMediaCollection('square_dark_logo');
            }

            if ($req->hasFile('dark_logo')) {
                $darkLogoFile = $req->file('dark_logo');
                $extension = strtolower($darkLogoFile->getClientOriginalExtension());
                $tmpPath = $darkLogoFile->getRealPath();

                $dest = $publicPath.DIRECTORY_SEPARATOR.'logo.svg';

                if ($extension === 'svg') {
                    file_put_contents($dest, file_get_contents($tmpPath));
                } else {
                    $image = $imageManager->decodePath($tmpPath);
                    $origWidth = $image->width();
                    $origHeight = $image->height();
                    $newHeight = 120;
                    $newWidth = intval($origWidth * ($newHeight / $origHeight));
                    $resized = $image->resize($newWidth, $newHeight);
                    $tmpPng = $publicPath.DIRECTORY_SEPARATOR.'tmp-dark-logo.png';
                    $resized->save($tmpPng);
                    $base64 = base64_encode(file_get_contents($tmpPng));
                    $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$newWidth.'" height="120"><image href="data:image/png;base64,'.$base64.'" height="120" width="'.$newWidth.'"/></svg>';
                    file_put_contents($dest, $svgContent);
                    if (file_exists($tmpPng)) {
                        unlink($tmpPng);
                    }
                }
                $setting->clearMediaCollection('dark_logo');
                $setting->addMediaFromRequest('dark_logo')
                    ->toMediaCollection('dark_logo');
            }

            if ($req->hasFile('square_light_logo')) {
                $setting->clearMediaCollection('square_light_logo');
                $setting->addMediaFromRequest('square_light_logo')
                    ->toMediaCollection('square_light_logo');
            }

            if ($req->hasFile('light_logo')) {
                $setting->clearMediaCollection('light_logo');
                $setting->addMediaFromRequest('light_logo')
                    ->toMediaCollection('light_logo');
            }
        } catch (\Throwable $e) {
            report($e);

            Cache::forget('shared_settings');

            return $this->respond('admin.dashboard', 'Settings saved but logo/favicon processing failed: '.$e->getMessage(), [], 200, 'warning');
        }

        Cache::forget('shared_settings');

        return $this->respond('admin.dashboard', 'Settings updated successfully');
    }
}
