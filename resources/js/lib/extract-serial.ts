/**
 * Extracts the serial number (or token) from a scanned QR value.
 *
 * Handles three shapes:
 *   1. A full URL (camera scan / paste), e.g.
 *      "https://host/qr/product-detail/SN-0007" -> "SN-0007"
 *   2. A slashed path fragment -> last segment.
 *   3. A keyboard-wedge (HID) scanner value where punctuation (":", "/", ".")
 *      was dropped, e.g. "qrproduct-detailSN-0007" -> "SN-0007". This recovers
 *      the same serial the camera scan produces.
 *
 * Anything that does not match a known shape is returned as-is.
 */
export function extractSerial(value: string): string {
    if (!value) return value;

    try {
        const url = new URL(value);
        const segments = url.pathname.split('/').filter(Boolean);
        return segments.length > 0 ? segments[segments.length - 1] : value;
    } catch {
        // Not a URL — check if it looks like a path with slashes
        if (value.includes('/')) {
            const segments = value.split('/').filter(Boolean);
            return segments.length > 0 ? segments[segments.length - 1] : value;
        }

        // Keyboard-wedge (HID) scanners often drop punctuation (":", "/", "."),
        // turning "https://host/qr/product-detail/SN-0007" into
        // "qrproduct-detailSN-0007". The QR path is always /qr/<type>/<serial>,
        // so strip the leading "qr" plus the lowercase type segment generically
        // (no fixed type list). The serial/token that follows starts with an
        // uppercase letter or digit.
        const mangled = value.replace(/^qr[a-z-]+(?=[A-Z0-9])/, '');
        return mangled !== '' && mangled !== value ? mangled : value;
    }
}
