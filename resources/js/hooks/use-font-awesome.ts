import { useEffect } from 'react';

const FA_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css';
const FA_LINK_ID = 'font-awesome-cdn';

/**
 * Lazy-loads Font Awesome CSS only when this hook is called.
 * Safe to call multiple times — only injects the link once.
 */
export function useFontAwesome() {
    useEffect(() => {
        if (document.getElementById(FA_LINK_ID)) return;
        if (document.querySelector('link[href*="font-awesome"]')) return;

        const link = document.createElement('link');
        link.id = FA_LINK_ID;
        link.rel = 'stylesheet';
        link.href = FA_CDN;
        link.crossOrigin = 'anonymous';
        link.referrerPolicy = 'no-referrer';
        document.head.appendChild(link);
    }, []);
}
