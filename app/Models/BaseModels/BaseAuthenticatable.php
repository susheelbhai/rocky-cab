<?php

namespace App\Models\BaseModels;

use App\Support\EmailVerification;
use App\Traits\HasFormattedDates;
use App\Traits\HasMediaConversions;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

abstract class BaseAuthenticatable extends Authenticatable implements HasMedia, MustVerifyEmail
{
    use HasApiTokens, HasFormattedDates, HasMediaConversions, InteractsWithMedia, MustVerifyEmailTrait, TwoFactorAuthenticatable {
        HasMediaConversions::registerMediaConversions insteadof InteractsWithMedia;
    }

    public function authRole(): string
    {
        return strtolower(class_basename(static::class));
    }

    public function hasVerifiedEmail(): bool
    {
        if (! EmailVerification::enabledFor($this->authRole())) {
            return true;
        }

        return ! is_null($this->email_verified_at);
    }

    public function sendEmailVerificationNotification(): void
    {
        if (! EmailVerification::enabledFor($this->authRole())) {
            return;
        }

        $this->notify(new VerifyEmail);
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->makeHidden(['two_factor_secret', 'two_factor_recovery_codes']);
        $this->append('two_factor_enabled');
    }

    public function getTwoFactorEnabledAttribute(): bool
    {
        return $this->hasEnabledTwoFactorAuthentication();
    }

    /**
     * Get the URL for the first media item in a collection.
     */
    protected function getMediaUrl(string $collection, string $default = '/images/avatar.svg'): string
    {
        $media = $this->getFirstMedia($collection);

        return $media ? $media->getUrl() : $default;
    }

    /**
     * Get an array of URLs for generated conversions.
     */
    /**
     * @return array<string, string>
     */
    protected function getMediaConvertedUrls(string $collection): array
    {
        $media = $this->getFirstMedia($collection);

        if (! $media) {
            return [];
        }

        $urls = [];

        foreach ($media->getGeneratedConversions() as $conversionName => $isGenerated) {
            if ($isGenerated) {
                $urls[$conversionName] = $media->getUrl($conversionName);
            }
        }

        return $urls;
    }
}
