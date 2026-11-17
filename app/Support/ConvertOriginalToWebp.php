<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Spatie\Image\Image;
use Spatie\MediaLibrary\MediaCollections\Events\MediaHasBeenAddedEvent;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * Re-encodes a freshly uploaded original raster image to compressed WebP.
 *
 * Runs on Spatie's MediaHasBeenAddedEvent, which fires in Filesystem::add()
 * immediately BEFORE createDerivedFiles(). By rewriting the stored original to
 * WebP here (and updating file_name / mime_type / size), all conversions that
 * run next are generated from the compressed WebP source automatically.
 *
 * Originals that are SVG or already WebP are left untouched.
 */
class ConvertOriginalToWebp
{
    /**
     * MIME types that already are (or must stay) their original format.
     *
     * @var array<int, string>
     */
    private const SKIP_MIME_TYPES = [
        'image/svg+xml',
        'image/webp',
    ];

    /** Fallback WebP encoding quality (0-100) when config is unset. */
    private const DEFAULT_QUALITY = 75;

    public function handle(MediaHasBeenAddedEvent $event): void
    {
        $this->convert($event->media);
    }

    public function convert(Media $media): void
    {
        if (! $this->shouldConvert($media)) {
            return;
        }

        $disk = Storage::disk($media->disk);
        $oldRelativePath = $media->getPathRelativeToRoot();

        if (! $disk->exists($oldRelativePath)) {
            return;
        }

        // Work on a local temp copy so the image driver can read/write it,
        // regardless of whether the media disk is local or remote.
        $tempSource = tempnam(sys_get_temp_dir(), 'mlwebp_src_');
        $tempWebp = $tempSource.'.webp';

        try {
            file_put_contents($tempSource, $disk->get($oldRelativePath));

            Image::useImageDriver(config('media-library.image_driver', 'gd'))
                ->loadFile($tempSource)
                ->quality($this->quality())
                ->save($tempWebp);

            if (! is_file($tempWebp) || filesize($tempWebp) === 0) {
                return;
            }

            $newFileName = $this->webpFileName($media->file_name);
            $newRelativePath = dirname($oldRelativePath).'/'.$newFileName;
            $newRelativePath = ltrim(str_replace('\\', '/', $newRelativePath), '/');

            $disk->put($newRelativePath, file_get_contents($tempWebp));

            if ($newRelativePath !== $oldRelativePath) {
                $disk->delete($oldRelativePath);
            }

            $media->file_name = $newFileName;
            $media->mime_type = 'image/webp';
            $media->size = (int) $disk->size($newRelativePath);
            $media->save();
        } catch (\Throwable $e) {
            report($e);
        } finally {
            @unlink($tempSource);
            @unlink($tempWebp);
        }
    }

    private function shouldConvert(Media $media): bool
    {
        if (! str_starts_with((string) $media->mime_type, 'image/')) {
            return false;
        }

        if (in_array($media->mime_type, self::SKIP_MIME_TYPES, true)) {
            return false;
        }

        if (method_exists($media, 'shouldAutoConvertToWebp')) {
            return $media->shouldAutoConvertToWebp();
        }

        return true;
    }

    private function quality(): int
    {
        $quality = (int) config('media-library.original_webp_quality', self::DEFAULT_QUALITY);

        return max(1, min(100, $quality));
    }

    private function webpFileName(string $fileName): string
    {
        $base = pathinfo($fileName, PATHINFO_FILENAME);

        return $base.'.webp';
    }
}
