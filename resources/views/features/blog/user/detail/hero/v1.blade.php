{{-- Blog Detail Hero v1 — Full-width image with overlay and metadata --}}
<section class="relative h-[45vh] min-h-[300px] w-full overflow-hidden md:h-[55vh]">
    @if (!empty($data['display_img']))
        <img src="{{ $data['display_img'] }}" alt="{{ $data['title'] }}" class="absolute inset-0 h-full w-full object-cover" />
    @endif
    <div class="absolute inset-0 bg-linear-to-t from-background via-black/50 to-black/60"></div>
    <div class="relative z-10 flex h-full items-end px-6 pb-10">
        <x-container>
            <div class="mx-auto max-w-3xl">
                @if (!empty($data['category']))
                    <span class="mb-3 inline-block rounded-full bg-primary/20 px-4 py-1 text-xs font-bold uppercase tracking-widest text-primary backdrop-blur-sm">
                        {{ $data['category'] }}
                    </span>
                @endif
                <h1 class="text-3xl font-black leading-tight tracking-tight text-white md:text-5xl">
                    {{ $data['title'] }}
                </h1>
                <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-white/60">
                    @if (!empty($data['author']))<span>By {{ $data['author'] }}</span>@endif
                    @if (!empty($data['created_date']))<span>• {{ $data['created_date'] }}</span>@endif
                </div>
            </div>
        </x-container>
    </div>
</section>
