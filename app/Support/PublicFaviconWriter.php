<?php

namespace App\Support;

use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use RuntimeException;

class PublicFaviconWriter
{
    public function write(string $sourcePath, string $extension, string $publicPath): void
    {
        $destPng = $publicPath.DIRECTORY_SEPARATOR.'apple-touch-icon.png';
        $destIco = $publicPath.DIRECTORY_SEPARATOR.'favicon.ico';
        $destSvg = $publicPath.DIRECTORY_SEPARATOR.'favicon.svg';

        if (strtolower($extension) === 'svg') {
            $svg = $this->normalizeSvgToUtf8((string) file_get_contents($sourcePath));
            file_put_contents($destSvg, $svg);

            $rasterPath = $this->rasterizeSvgToTempPng($svg);
            $this->writeAppleTouchIconAndIco($rasterPath, $destPng, $destIco);

            if (is_file($rasterPath)) {
                unlink($rasterPath);
            }

            return;
        }

        $this->writeAppleTouchIconAndIco($sourcePath, $destPng, $destIco);

        $base64 = base64_encode((string) file_get_contents($destPng));
        $svgContent = '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="160"><image href="data:image/png;base64,'.$base64.'" height="160" width="160"/></svg>';
        file_put_contents($destSvg, $svgContent);
    }

    private function rasterizeSvgToTempPng(string $svg): string
    {
        if (! extension_loaded('imagick')) {
            throw new RuntimeException('Imagick is required to generate favicon.ico and apple-touch-icon.png from an SVG logo.');
        }

        // Imagick's built-in SVG engine ignores CSS class fills (common in CorelDRAW
        // exports). Inline presentation attributes before rasterizing.
        $svgForRaster = $this->inlineSvgCssPresentationAttributes($svg);

        // PHP upload temp paths have no extension; write a real .svg for Imagick.
        $tempSvg = sys_get_temp_dir().DIRECTORY_SEPARATOR.'favicon-source-'.uniqid('', true).'.svg';
        $tempPng = sys_get_temp_dir().DIRECTORY_SEPARATOR.'favicon-raster-'.uniqid('', true).'.png';

        if (file_put_contents($tempSvg, $svgForRaster) === false) {
            throw new RuntimeException('Failed to prepare SVG logo for favicon rasterization.');
        }

        try {
            $imagick = new \Imagick;
            $imagick->setBackgroundColor(new \ImagickPixel('transparent'));
            $imagick->setResolution(144, 144);
            $imagick->readImage($tempSvg);

            // Q16-HDRI ImageMagick can write PNGs that look black unless we force
            // 8-bit sRGB before export.
            if (defined('Imagick::COLORSPACE_SRGB') && method_exists($imagick, 'transformImageColorspace')) {
                $imagick->transformImageColorspace(\Imagick::COLORSPACE_SRGB);
            }
            $imagick->setImageDepth(8);
            $imagick->setImageFormat('png32');
            $imagick->writeImage($tempPng);
            $imagick->clear();
            $imagick->destroy();
        } finally {
            if (is_file($tempSvg)) {
                unlink($tempSvg);
            }
        }

        return $tempPng;
    }

    private function normalizeSvgToUtf8(string $contents): string
    {
        if (str_starts_with($contents, "\xFF\xFE")) {
            $contents = mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16LE') ?: $contents;
        } elseif (str_starts_with($contents, "\xFE\xFF")) {
            $contents = mb_convert_encoding(substr($contents, 2), 'UTF-8', 'UTF-16BE') ?: $contents;
        } elseif (str_starts_with($contents, "\xEF\xBB\xBF")) {
            $contents = substr($contents, 3);
        }

        $contents = preg_replace('/encoding=["\']UTF-16(?:LE|BE)?["\']/i', 'encoding="UTF-8"', $contents, 1) ?? $contents;

        return $contents;
    }

    private function inlineSvgCssPresentationAttributes(string $svg): string
    {
        $styles = [];

        if (preg_match('/<style[^>]*>(.*?)<\/style>/si', $svg, $styleMatch) === 1) {
            $css = preg_replace('/<!\[CDATA\[|\]\]>/', '', $styleMatch[1]) ?? $styleMatch[1];

            if (preg_match_all('/\.([A-Za-z0-9_-]+)\s*\{([^}]*)\}/', $css, $rules, PREG_SET_ORDER) > 0) {
                foreach ($rules as $rule) {
                    $props = [];

                    foreach (explode(';', $rule[2]) as $declaration) {
                        $declaration = trim($declaration);

                        if ($declaration === '' || ! str_contains($declaration, ':')) {
                            continue;
                        }

                        [$name, $value] = array_map('trim', explode(':', $declaration, 2));
                        $props[strtolower($name)] = $value;
                    }

                    $styles[$rule[1]] = $props;
                }
            }
        }

        if ($styles === []) {
            return $svg;
        }

        $presentationKeys = [
            'fill',
            'stroke',
            'stroke-width',
            'opacity',
            'fill-opacity',
            'stroke-opacity',
        ];

        return preg_replace_callback(
            '/<([a-zA-Z0-9:]+)([^>]*?)\sclass="([^"]+)"([^>]*?)(\/?)>/',
            function (array $match) use ($styles, $presentationKeys): string {
                $before = $match[2];
                $after = $match[4];
                $attrs = '';

                foreach (preg_split('/\s+/', trim($match[3])) ?: [] as $class) {
                    if (! isset($styles[$class])) {
                        continue;
                    }

                    foreach ($styles[$class] as $name => $value) {
                        if (! in_array($name, $presentationKeys, true)) {
                            continue;
                        }

                        if (preg_match('/\s'.preg_quote($name, '/').'=/', $before.$after.$attrs) === 1) {
                            continue;
                        }

                        $attrs .= ' '.$name.'="'.htmlspecialchars($value, ENT_QUOTES).'"';
                    }
                }

                return '<'.$match[1].$before.$attrs.$after.$match[5].'>';
            },
            $svg
        ) ?? $svg;
    }

    private function writeAppleTouchIconAndIco(string $sourcePath, string $destPng, string $destIco): void
    {
        $imageManager = new ImageManager(new GdDriver);

        $imageManager->decodePath($sourcePath)->resize(160, 160)->save($destPng);

        $tmpIcoPng = sys_get_temp_dir().DIRECTORY_SEPARATOR.'favicon-32-'.uniqid('', true).'.png';
        $imageManager->decodePath($sourcePath)->resize(32, 32)->save($tmpIcoPng);
        $this->writeIcoFromPng($tmpIcoPng, $destIco);

        if (is_file($tmpIcoPng)) {
            unlink($tmpIcoPng);
        }
    }

    private function writeIcoFromPng(string $pngPath, string $destIco): void
    {
        $pngData = (string) file_get_contents($pngPath);
        $pngSize = strlen($pngData);
        $icoHeader = pack('vvv', 0, 1, 1);
        $dirEntry = pack('CCCCvvVV', 32, 32, 0, 0, 1, 32, $pngSize, 6 + 16);
        file_put_contents($destIco, $icoHeader.$dirEntry.$pngData);
    }
}
