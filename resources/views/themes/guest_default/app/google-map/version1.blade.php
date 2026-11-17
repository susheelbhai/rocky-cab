{{-- Google Map — iframe is created on the first scroll, wheel, move, touch, key, or click. --}}
@if(config('app.google_map'))
<section
    class="w-full"
    data-map-url="{{ config('app.google_map') }}"
    data-iframe-attrs='style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"'
    x-data="{
        showMap: false,
        init() {
            const events = ['scroll', 'wheel', 'mousemove', 'touchstart', 'keydown', 'click'];
            const onInteract = () => {
                events.forEach((event) => window.removeEventListener(event, onInteract, { capture: true }));
                this.open();
            };
            events.forEach((event) => window.addEventListener(event, onInteract, { passive: true, capture: true }));
        },
        open() {
            if (this.showMap) {
                return;
            }
            this.showMap = true;
            const iframe = document.createElement('iframe');
            iframe.src = this.$root.dataset.mapUrl;
            iframe.title = 'Office location on Google Maps';
            iframe.className = 'block h-[400px] w-full border-0';
            iframe.width = '100%';
            iframe.height = '400';
            (this.$root.dataset.iframeAttrs.match(/([\w-]+)=\x22([^\x22]*)\x22/g) || []).forEach((pair) => {
                const eq = pair.indexOf('=');
                iframe.setAttribute(pair.slice(0, eq), pair.slice(eq + 2, -1));
            });
            iframe.setAttribute('allowfullscreen', '');
            this.$refs.slot.appendChild(iframe);
        }
    }"
>
    <div x-show="!showMap" class="flex h-[400px] w-full items-center justify-center bg-muted">
        <p class="text-sm text-muted-foreground">Map loads when you scroll or interact</p>
    </div>
    <div x-show="showMap" x-cloak x-ref="slot" class="h-[400px] w-full"></div>
</section>
@endif
