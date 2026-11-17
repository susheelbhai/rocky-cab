type ConvertedMedia = Record<string, string> | unknown[] | null | undefined;

/**
 * Resolve a media URL from generated conversions, falling back to the original.
 * PHP serializes empty conversions as [] — treat arrays as "no conversions".
 */
export function getMediaUrl(
    converted: ConvertedMedia,
    original?: string | null,
    conversion: string = 'medium',
): string | undefined {
    if (
        converted &&
        !Array.isArray(converted) &&
        typeof converted === 'object' &&
        conversion in converted
    ) {
        const url = (converted as Record<string, string>)[conversion];

        if (url) {
            return url;
        }
    }

    return original ?? undefined;
}
