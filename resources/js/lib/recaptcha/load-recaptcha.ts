import type { Grecaptcha } from './types';

let pending: Promise<Grecaptcha> | null = null;

/**
 * Load Google's reCAPTCHA script once per page and resolve when `grecaptcha` is ready.
 * v2 uses explicit rendering; v3 loads with the site key so `execute()` is available.
 */
export function loadRecaptcha(version: 'v2' | 'v3', siteKey: string): Promise<Grecaptcha> {
    if (pending) {
        return pending;
    }

    pending = new Promise<Grecaptcha>((resolve, reject) => {
        const whenReady = () => {
            const grecaptcha = window.grecaptcha;
            if (!grecaptcha) {
                pending = null;
                reject(new Error('reCAPTCHA failed to initialise'));
                return;
            }
            grecaptcha.ready(() => resolve(grecaptcha));
        };

        if (window.grecaptcha?.ready) {
            whenReady();
            return;
        }

        const script = document.createElement('script');
        script.src =
            version === 'v3'
                ? `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(siteKey)}`
                : 'https://www.google.com/recaptcha/api.js?render=explicit';
        script.async = true;
        script.defer = true;
        script.onload = whenReady;
        script.onerror = () => {
            pending = null;
            reject(new Error('Failed to load reCAPTCHA'));
        };
        document.head.appendChild(script);
    });

    return pending;
}
