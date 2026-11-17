{{-- Service Card v6 — Bento card (image bg with overlay text) --}}
@php $isLarge = $idx === 0 || $idx % 4 === 0; @endphp
<a
    href="{{ route('serviceDetail', $service->slug) }}"
    class="group relative block cursor-pointer overflow-hidden rounded-div transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl {{ $isLarge ? 'md:col-span-2 md:row-span-2' : '' }}"
>
    <div class="relative {{ $isLarge ? 'h-72 md:h-full min-h-[400px]' : 'h-56 md:h-64' }}">
        @if ($service->display_img)
            <img src="{{ $service->display_img }}" alt="{{ $service->title }}" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
        @else
            <div class="absolute inset-0 bg-linear-to-br from-primary/20 via-primary/10 to-accent/20"></div>
        @endif
        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/30 to-transparent"></div>
    </div>

    <div class="absolute inset-0 flex flex-col justify-end p-6 md:p-8">
        <span class="mb-2 text-xs font-bold uppercase tracking-widest text-primary">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
        <h3 class="font-bold text-white {{ $isLarge ? 'text-2xl md:text-3xl' : 'text-lg md:text-xl' }}">{{ $service->title }}</h3>
        <p class="mt-2 line-clamp-2 text-sm text-white/70">{{ $service->short_description }}</p>
        <span class="mt-3 inline-flex items-center text-sm font-semibold text-primary opacity-0 transition-opacity group-hover:opacity-100">Explore →</span>
    </div>
</a>
