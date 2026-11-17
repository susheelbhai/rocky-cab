import { cleanup, renderHook } from '@testing-library/react';
import { afterEach, beforeEach, describe, expect, it } from 'vitest';

import { useFontAwesome } from './use-font-awesome';

const FA_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css';

function faLinks(): HTMLLinkElement[] {
    return Array.from(document.head.querySelectorAll<HTMLLinkElement>('link[href*="font-awesome"]'));
}

describe('useFontAwesome', () => {
    beforeEach(() => {
        // Reset the jsdom head so each test starts from a clean DOM.
        document.head.innerHTML = '';
    });

    afterEach(() => {
        cleanup();
        document.head.innerHTML = '';
    });

    it('injects the Font Awesome <link> exactly once', () => {
        renderHook(() => useFontAwesome());

        expect(faLinks()).toHaveLength(1);
    });

    it('is idempotent across multiple mounts — only one FA link in the DOM', () => {
        renderHook(() => useFontAwesome());
        renderHook(() => useFontAwesome());
        renderHook(() => useFontAwesome());

        expect(faLinks()).toHaveLength(1);
        expect(document.head.querySelectorAll('#font-awesome-cdn')).toHaveLength(1);
    });

    it('injects nothing when an element with id "font-awesome-cdn" already exists', () => {
        // Pre-existing guard element that is NOT a font-awesome link — the id
        // guard alone must stop injection.
        const existing = document.createElement('link');
        existing.id = 'font-awesome-cdn';
        existing.rel = 'stylesheet';
        existing.href = 'https://example.test/some-other-styles.css';
        document.head.appendChild(existing);

        renderHook(() => useFontAwesome());

        // Still only the pre-existing element; the hook injected nothing.
        expect(document.head.querySelectorAll('link')).toHaveLength(1);
        expect(faLinks()).toHaveLength(0);
    });

    it('injects nothing when any link[href*="font-awesome"] already exists (even without the id)', () => {
        const existing = document.createElement('link');
        existing.rel = 'stylesheet';
        // A font-awesome href but no matching id — the href guard must stop injection.
        existing.href = 'https://cdn.example.test/font-awesome/6.5.1/css/all.min.css';
        document.head.appendChild(existing);

        renderHook(() => useFontAwesome());

        expect(faLinks()).toHaveLength(1);
        expect(document.head.querySelectorAll('#font-awesome-cdn')).toHaveLength(0);
    });

    it('injects a link whose href points at the 7.3.1 CDN', () => {
        renderHook(() => useFontAwesome());

        const [link] = faLinks();
        expect(link).toBeInTheDocument();
        expect(link.href).toBe(FA_CDN);
    });
});
