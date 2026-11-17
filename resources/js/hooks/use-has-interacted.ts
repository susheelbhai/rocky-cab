import { useEffect, useState } from 'react';

/** Same signals the deferred analytics scripts already treat as a visitor arriving. */
const INTERACTION_EVENTS = ['scroll', 'wheel', 'mousemove', 'touchstart', 'keydown', 'click'] as const;

/**
 * Becomes true after the first scroll, wheel, pointer move, touch, key, or click.
 * Stays false for a crawler that never interacts, so embeds can wait.
 */
export function useHasInteracted(): boolean {
    const [hasInteracted, setHasInteracted] = useState(false);

    useEffect(() => {
        if (hasInteracted) {
            return;
        }

        const onInteract = () => {
            setHasInteracted(true);
        };

        INTERACTION_EVENTS.forEach((event) => {
            window.addEventListener(event, onInteract, { passive: true, capture: true });
        });

        return () => {
            INTERACTION_EVENTS.forEach((event) => {
                window.removeEventListener(event, onInteract, { capture: true });
            });
        };
    }, [hasInteracted]);

    return hasInteracted;
}
