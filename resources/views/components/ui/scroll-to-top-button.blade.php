@props([
    'variant' => 'ring', // ring | pie | arrow
    'showAfterPercent' => 5,
])

@php
    $variant = in_array($variant, ['ring','pie','arrow'], true) ? $variant : 'ring';
    $showAfterPercent = is_numeric($showAfterPercent) ? (float) $showAfterPercent : 5;
@endphp

@if($variant === 'arrow')
<button
    type="button"
    data-scroll-to-top
    data-variant="arrow"
    data-show-after-percent="{{ $showAfterPercent }}"
    aria-label="Back to top"
    class="fixed bottom-4 right-4 z-50 hidden h-14 w-14 cursor-pointer items-center justify-center rounded-full bg-primary text-primary-foreground shadow-lg ring-2 ring-secondary ring-offset-2 ring-offset-background transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2"
>
    <span class="text-2xl font-semibold leading-none">↑</span>
</button>
@elseif($variant === 'pie')
<button
    type="button"
    data-scroll-to-top
    data-variant="pie"
    data-show-after-percent="{{ $showAfterPercent }}"
    aria-label="Back to top"
    class="fixed bottom-4 right-4 z-50 hidden h-12 w-12 cursor-pointer items-center justify-center rounded-full shadow-lg ring-1 ring-border transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-ring"
>
    <span class="relative inline-flex h-full w-full items-center justify-center rounded-full bg-background">
        <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 48 48" aria-hidden="true">
            <circle cx="24" cy="24" r="20" fill="var(--secondary)" fill-opacity="0.35" />
            <path data-pie-slice fill="var(--primary)" fill-opacity="1"></path>
        </svg>
        <span class="relative z-10 text-xl font-semibold leading-none text-white">↑</span>
    </span>
</button>
@else
{{-- ring (default) --}}
<button
    type="button"
    data-scroll-to-top
    data-variant="ring"
    data-show-after-percent="{{ $showAfterPercent }}"
    aria-label="Back to top"
    class="fixed bottom-4 right-4 z-50 hidden h-12 w-12 cursor-pointer items-center justify-center rounded-full shadow-lg ring-1 ring-border transition hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-ring"
>
    <span class="relative inline-flex h-full w-full items-center justify-center rounded-full bg-background text-primary">
        <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 48 48" aria-hidden="true">
            <circle cx="24" cy="24" r="20" fill="none" stroke="var(--secondary)" stroke-opacity="0.35" stroke-width="4" />
            <circle data-ring-progress cx="24" cy="24" r="20" fill="none" stroke="var(--primary)" stroke-width="4" stroke-linecap="round" />
        </svg>
        <span class="relative z-10 text-xl font-semibold leading-none">↑</span>
    </span>
</button>
@endif

<script>
    (function () {
        if (window.__scrollToTopInit) return;
        window.__scrollToTopInit = true;

        var TWO_PI_R20 = 2 * Math.PI * 20;

        function clamp(n, min, max) {
            return Math.max(min, Math.min(max, n));
        }

        function update(btn) {
            var variant = btn.getAttribute('data-variant') || 'ring';
            var showAfter = parseFloat(btn.getAttribute('data-show-after-percent') || '5');

            var scrollTop = window.scrollY || 0;
            var scrollable = document.documentElement.scrollHeight - window.innerHeight;
            var pct = scrollable <= 0 ? 0 : (scrollTop / scrollable) * 100;
            pct = clamp(pct, 0, 100);

            var shouldShow = pct > showAfter;
            btn.classList.toggle('hidden', !shouldShow);
            btn.classList.toggle('inline-flex', shouldShow);

            if (!shouldShow) return;

            btn.setAttribute('aria-label', 'Back to top (' + Math.round(pct) + '% scrolled)');

            if (variant === 'arrow') return;

            if (variant === 'pie') {
                var pieSlice = btn.querySelector('[data-pie-slice]');
                if (pieSlice) {
                    var angle = clamp((pct / 100) * 360, 0, 359.999);
                    if (angle <= 0) { pieSlice.setAttribute('d', ''); return; }
                    var theta = (angle * Math.PI) / 180;
                    var cx = 24, cy = 24, r = 20;
                    var x = cx + r * Math.sin(theta);
                    var y = cy - r * Math.cos(theta);
                    var largeArc = angle > 180 ? 1 : 0;
                    pieSlice.setAttribute('d', 'M ' + cx + ' ' + cy + ' L ' + cx + ' ' + (cy - r) + ' A ' + r + ' ' + r + ' 0 ' + largeArc + ' 1 ' + x + ' ' + y + ' Z');
                }
                return;
            }

            // ring
            var ringProg = btn.querySelector('[data-ring-progress]');
            if (ringProg) {
                ringProg.setAttribute('stroke-dasharray', String(TWO_PI_R20));
                ringProg.setAttribute('stroke-dashoffset', String((1 - pct / 100) * TWO_PI_R20));
            }
        }

        function updateAll() {
            var buttons = document.querySelectorAll('[data-scroll-to-top]');
            for (var i = 0; i < buttons.length; i++) update(buttons[i]);
        }

        window.addEventListener('scroll', updateAll, { passive: true });
        window.addEventListener('resize', updateAll);
        window.addEventListener('DOMContentLoaded', function () {
            updateAll();
            document.addEventListener('click', function (e) {
                var btn = e.target && e.target.closest ? e.target.closest('[data-scroll-to-top]') : null;
                if (!btn) return;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    })();
</script>
