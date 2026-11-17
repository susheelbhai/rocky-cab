{{-- Contact Map v1 — iframe is created on the first scroll, wheel, move, touch, key, or click. --}}
@if(!empty($data->map_embad_url))
<div
    class="mt-10 lg:mt-12"
    data-map-url="{{ $data->map_embad_url }}"
    data-iframe-attrs='style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"'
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
            iframe.className = 'block h-[380px] w-full border-0';
            iframe.width = '100%';
            iframe.height = '380';
            (this.$root.dataset.iframeAttrs.match(/([\w-]+)=\x22([^\x22]*)\x22/g) || []).forEach((pair) => {
                const eq = pair.indexOf('=');
                iframe.setAttribute(pair.slice(0, eq), pair.slice(eq + 2, -1));
            });
            iframe.setAttribute('allowfullscreen', '');
            this.$refs.slot.appendChild(iframe);
        }
    }"
>
    <h3 class="mb-3 text-base font-semibold">Find us on the map</h3>
    <div class="overflow-hidden rounded-div border border-border bg-card shadow-[0_20px_45px_rgba(0,0,0,0.08)]">
        <div x-show="!showMap" class="flex h-[380px] w-full items-center justify-center bg-muted">
            <p class="text-sm text-muted-foreground">Map loads when you scroll or interact</p>
        </div>
        <div x-show="showMap" x-cloak x-ref="slot" class="h-[380px] w-full"></div>
    </div>
</div>
@endif
