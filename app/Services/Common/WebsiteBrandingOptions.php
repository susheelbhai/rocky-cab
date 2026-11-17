<?php

namespace App\Services\Common;

use App\Models\Dashboard\Setting;
use App\Models\Webpages\PageContact;
use App\Services\Common\Concerns\AbsolutizesMediaUrls;

class WebsiteBrandingOptions
{
    use AbsolutizesMediaUrls;

    /**
     * @return array<string, mixed>
     */
    public function get(): array
    {
        if (! config('features.dashboard', false)) {
            return $this->defaultSettings();
        }

        $setting = app(Setting::class)::query()->find(1);

        if ($setting === null) {
            return $this->defaultSettings();
        }

        $data = [
            'app_name' => $setting->app_name,
            'short_description' => $setting->short_description,
            'address' => $setting->address,
            'email' => $setting->email,
            'phone' => $setting->phone,
            'whatsapp' => $setting->whatsapp !== null && $setting->whatsapp !== ''
                ? '91'.$setting->whatsapp
                : null,
            'facebook' => $setting->facebook,
            'twitter' => $setting->twitter,
            'instagram' => $setting->instagram,
            'linkedin' => $setting->linkedin,
            'youtube' => $setting->youtube,
            'favicon' => $this->absoluteMediaUrl($setting->favicon),
            'dark_logo' => $this->absoluteMediaUrl($setting->dark_logo),
            'light_logo' => $this->absoluteMediaUrl($setting->light_logo),
            'square_dark_logo' => $this->absoluteMediaUrl($setting->square_dark_logo),
            'square_light_logo' => $this->absoluteMediaUrl($setting->square_light_logo),
            'working_hour' => $this->workingHour(),
        ];

        if (isset($setting->trust_badges)) {
            $data['trust_badges'] = $setting->trust_badges;
        }

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultSettings(): array
    {
        return [
            'app_name' => config('app.name'),
            'short_description' => null,
            'address' => null,
            'email' => null,
            'phone' => null,
            'whatsapp' => null,
            'facebook' => null,
            'twitter' => null,
            'instagram' => null,
            'linkedin' => null,
            'youtube' => null,
            'favicon' => $this->absoluteMediaUrl(config('app.favicon')),
            'dark_logo' => $this->absoluteMediaUrl(config('app.dark_logo')),
            'light_logo' => $this->absoluteMediaUrl(config('app.light_logo')),
            'square_dark_logo' => $this->absoluteMediaUrl(config('app.square_dark_logo')),
            'square_light_logo' => $this->absoluteMediaUrl(config('app.square_light_logo')),
            'working_hour' => config('app.working_hour'),
        ];
    }

    private function workingHour(): ?string
    {
        if (! config('features.webpages', false)) {
            return config('app.working_hour');
        }

        $pageContact = app(PageContact::class)::query()->find(1);

        return $pageContact?->working_hour ?? config('app.working_hour');
    }
}
