// Public reCAPTCHA config shared from App\Support\Recaptcha::frontendConfig() (never holds the secret).
export interface RecaptchaConfig {
    enabled: boolean;
    version: 'v2' | 'v3';
    siteKey: string | null;
}

// Minimal surface of the global `grecaptcha` object we rely on.
export interface Grecaptcha {
    ready: (callback: () => void) => void;
    render: (
        container: HTMLElement,
        params: {
            sitekey: string;
            callback?: (token: string) => void;
            'expired-callback'?: () => void;
            'error-callback'?: () => void;
        },
    ) => number;
    reset: (widgetId?: number) => void;
    getResponse: (widgetId?: number) => string;
    execute: (siteKey: string, options: { action: string }) => Promise<string>;
}

declare global {
    interface Window {
        grecaptcha?: Grecaptcha;
    }
}
