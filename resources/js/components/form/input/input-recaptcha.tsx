import { usePage } from '@inertiajs/react';
import { useCallback, useEffect, useRef } from 'react';
import InputError from '@/components/form/input/input-error';
import { loadRecaptcha } from '@/lib/recaptcha/load-recaptcha';
import type { RecaptchaConfig } from '@/lib/recaptcha/types';
import type { InputDivProps } from '../container/input-types';
import { InputWrapper } from '../container/input-wrapper';

/**
 * Google reCAPTCHA field. Reads the public config from the shared `captcha` prop and
 * stores the token in `inputDivData.data[name]` (default `g-recaptcha-response`).
 * Renders nothing when captcha is disabled.
 *  - v2: checkbox widget; reset when the token is spent (successful submit / captcha error).
 *  - v3: invisible; a fresh token is fetched on mount, every 90s, and after each use.
 */
export default function InputRecaptcha({ name = 'g-recaptcha-response', inputDivData, className }: InputDivProps) {
    const { captcha } = usePage().props as unknown as { captcha?: RecaptchaConfig };
    const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };

    const enabled = Boolean(captcha?.enabled && captcha.siteKey);
    const version = captcha?.version === 'v3' ? 'v3' : 'v2';
    const siteKey = captcha?.siteKey ?? '';
    const value = (data[name] as string | undefined) ?? '';
    const error = errors?.[name]?.[0];

    const containerRef = useRef<HTMLDivElement>(null);
    const widgetId = useRef<number | null>(null);
    const setDataRef = useRef(setData);
    setDataRef.current = setData;

    const refreshV3Token = useCallback(() => {
        loadRecaptcha('v3', siteKey)
            .then((grecaptcha) => grecaptcha.execute(siteKey, { action: 'contact' }))
            .then((token) => setDataRef.current(name, token))
            .catch(() => setDataRef.current(name, ''));
    }, [siteKey, name]);

    const resetV2Widget = useCallback(() => {
        if (widgetId.current !== null && window.grecaptcha) {
            window.grecaptcha.reset(widgetId.current);
        }
    }, []);

    // Load the script; render the v2 widget or keep the v3 token fresh (tokens expire after 2 min).
    useEffect(() => {
        if (!enabled) {
            return;
        }

        if (version === 'v3') {
            const interval = window.setInterval(refreshV3Token, 90_000);

            return () => window.clearInterval(interval);
        }

        let cancelled = false;
        loadRecaptcha('v2', siteKey)
            .then((grecaptcha) => {
                if (cancelled || !containerRef.current || widgetId.current !== null) {
                    return;
                }
                widgetId.current = grecaptcha.render(containerRef.current, {
                    sitekey: siteKey,
                    callback: (token) => setDataRef.current(name, token),
                    'expired-callback': () => setDataRef.current(name, ''),
                    'error-callback': () => setDataRef.current(name, ''),
                });
            })
            .catch(() => {});

        return () => {
            cancelled = true;
        };
    }, [enabled, version, siteKey, name, refreshV3Token]);

    // Token cleared (initial mount or form reset after a successful submit).
    useEffect(() => {
        if (!enabled || value !== '') {
            return;
        }
        if (version === 'v3') {
            refreshV3Token();
        } else if (widgetId.current !== null && window.grecaptcha?.getResponse(widgetId.current)) {
            resetV2Widget();
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [value, enabled]);

    // Server rejected the captcha — the token is spent, get a new one.
    useEffect(() => {
        if (!enabled || !error) {
            return;
        }
        if (version === 'v3') {
            refreshV3Token();
        } else {
            resetV2Widget();
            setDataRef.current(name, '');
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [error]);

    if (!enabled) {
        return null;
    }

    return (
        <InputWrapper className={className}>
            {version === 'v2' && <div ref={containerRef} />}
            <InputError message={error} />
        </InputWrapper>
    );
}
