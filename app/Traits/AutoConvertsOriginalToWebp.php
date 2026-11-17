<?php

namespace App\Traits;

/**
 * Adds an opt-out flag controlling whether a media record's original raster
 * image is re-encoded to compressed WebP on upload.
 *
 * Defaults to true on the media model. A particular owner model can override
 * it by declaring `public bool $autoConvertToWebp = false;` or by implementing
 * `shouldAutoConvertToWebp(): bool` — the owner's value wins over the default.
 */
trait AutoConvertsOriginalToWebp
{
    public bool $autoConvertToWebp = true;

    /**
     * Resolve whether this media's original should be auto-converted to WebP.
     * The owning model (if any) may override the media-level default.
     */
    public function shouldAutoConvertToWebp(): bool
    {
        $owner = $this->model ?? null;

        if ($owner !== null) {
            if (method_exists($owner, 'shouldAutoConvertToWebp')) {
                return (bool) $owner->shouldAutoConvertToWebp();
            }

            if (property_exists($owner, 'autoConvertToWebp')) {
                return (bool) $owner->autoConvertToWebp;
            }
        }

        return $this->autoConvertToWebp;
    }
}
