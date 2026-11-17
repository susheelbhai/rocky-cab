<?php

namespace App\Traits;

/**
 * SVG and other media without generated conversions should still resolve URLs.
 * SVGs skip all conversions — always serve the original file.
 */
trait FallsBackWhenConversionMissing
{
    public function getUrl(string $conversionName = ''): string
    {
        if ($conversionName !== '' && $this->isSvg()) {
            return parent::getUrl();
        }

        if ($conversionName !== '' && ! $this->hasGeneratedConversion($conversionName)) {
            return parent::getUrl();
        }

        return parent::getUrl($conversionName);
    }

    public function getPath(string $conversionName = ''): string
    {
        if ($conversionName !== '' && $this->isSvg()) {
            return parent::getPath();
        }

        if ($conversionName !== '' && ! $this->hasGeneratedConversion($conversionName)) {
            return parent::getPath();
        }

        return parent::getPath($conversionName);
    }

    public function getTemporaryUrl(?\DateTimeInterface $expiration = null, string $conversionName = '', array $options = []): string
    {
        if ($conversionName !== '' && $this->isSvg()) {
            return parent::getTemporaryUrl($expiration, '', $options);
        }

        if ($conversionName !== '' && ! $this->hasGeneratedConversion($conversionName)) {
            return parent::getTemporaryUrl($expiration, '', $options);
        }

        return parent::getTemporaryUrl($expiration, $conversionName, $options);
    }

    protected function isSvg(): bool
    {
        return $this->mime_type === 'image/svg+xml';
    }
}
