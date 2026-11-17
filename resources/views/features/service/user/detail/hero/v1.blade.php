{{-- Service Detail Hero v1 — Full-width image with overlay --}}
<section class="relative h-[40vh] min-h-[280px] w-full overflow-hidden md:h-[50vh]">
    @if (!empty($data['display_img']))
        <img src="{{ $data['display_img'] }}" alt="{{ $data['title'] }}" class="absolute inset-0 h-full w-full object-cover" />
    @endif
    <div class="absolute inset-0 bg-linear-to-t from-background via-black/50 to-black/60"></div>
    <div class="relative z-10 flex h-full items-end px-6 pb-10">
        <x-container>
            <span class="mb-3 inline-block rounded-full bg-primary/20 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary backdrop-blur-sm">
                Service
            </span>
            <h1 class="text-3xl font-black tracking-tight text-white md:text-5xl">{{ $data['title'] }}</h1>
        </x-container>
    </div>
</section>
