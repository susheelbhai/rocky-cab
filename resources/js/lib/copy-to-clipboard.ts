/**
 * Copy text to clipboard with fallback for non-HTTPS environments.
 * Works on HTTP, inside modals, and across all modern browsers.
 */
export function copyToClipboard(text: string): Promise<void> {
    // Use modern Clipboard API on secure contexts
    if (navigator.clipboard && window.isSecureContext) {
        return navigator.clipboard.writeText(text);
    }

    // Fallback: contentEditable span + Selection API
    // This works on HTTP and inside modals (unlike textarea + execCommand which can fail)
    return new Promise((resolve, reject) => {
        const span = document.createElement('span');
        span.textContent = text;
        span.style.whiteSpace = 'pre';
        span.style.position = 'fixed';
        span.style.left = '-9999px';
        span.style.top = '-9999px';
        span.style.opacity = '0';

        document.body.appendChild(span);

        const selection = window.getSelection();
        const range = document.createRange();
        range.selectNodeContents(span);

        if (selection) {
            selection.removeAllRanges();
            selection.addRange(range);
        }

        try {
            const success = document.execCommand('copy');
            if (selection) selection.removeAllRanges();
            document.body.removeChild(span);
            if (success) {
                resolve();
            } else {
                reject(new Error('execCommand copy failed'));
            }
        } catch (err) {
            if (selection) selection.removeAllRanges();
            document.body.removeChild(span);
            reject(err);
        }
    });
}
