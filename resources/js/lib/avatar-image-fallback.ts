import type { SyntheticEvent } from 'react';

/**
 * When `/images/avatar.svg` is missing (404), naive `onError` handlers that
 * always set `src` back to that URL cause an infinite reload loop. Use this
 * handler instead: after one redirect to the public placeholder, fall back to an
 * inline data-URI SVG (always loadable).
 */
const INLINE_AVATAR_PLACEHOLDER =
    'data:image/svg+xml,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="200" viewBox="0 0 200 200"><rect width="200" height="200" fill="#374151"/><circle cx="100" cy="80" r="35" fill="#9ca3af"/><ellipse cx="100" cy="170" rx="55" ry="45" fill="#9ca3af"/></svg>',
    );

export const USER_AVATAR_FALLBACK_URL = '/images/avatar.svg';

function urlLooksLikeAvatarPlaceholder(url: string): boolean {
    return url.includes('avatar.svg');
}

export function handleAvatarImageError(
    e: SyntheticEvent<HTMLImageElement, Event>,
    fallbackUrl: string = USER_AVATAR_FALLBACK_URL,
): void {
    const img = e.currentTarget;
    const resolved = img.currentSrc || img.src || '';

    if (
        urlLooksLikeAvatarPlaceholder(resolved) ||
        img.dataset.avatarImgFallback === 'final'
    ) {
        img.onerror = null;
        img.dataset.avatarImgFallback = 'final';
        img.src = INLINE_AVATAR_PLACEHOLDER;
        return;
    }

    // Already retargeted once; never loop again.
    if (img.dataset.avatarImgFallback === '1') {
        img.onerror = null;
        img.dataset.avatarImgFallback = 'final';
        img.src = INLINE_AVATAR_PLACEHOLDER;
        return;
    }

    img.dataset.avatarImgFallback = '1';
    img.src = fallbackUrl;
}
