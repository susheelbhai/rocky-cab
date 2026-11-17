{{-- Blog Detail Hero v2 — Minimal centered text on muted background --}}
<section class="border-b border-border bg-muted/30 py-16 md:py-24">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-3xl text-center">
            @if (!empty($data['category']))
                <span class="mb-4 inline-block text-xs font-bold uppercase tracking-widest text-primary">
                    {{ $data['category'] }}
                </span>
            @endif
            <h1 class="text-3xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">
                {{ $data['title'] }}
            </h1>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-sm text-muted-foreground">
                @if (!empty($data['author']))<span>By {{ $data['author'] }}</span>@endif
                @if (!empty($data['created_date']))<span>• {{ $data['created_date'] }}</span>@endif
            </div>
            @if (!empty($data['display_img']))
                <div class="mt-10 overflow-hidden rounded-div shadow-lg ring-1 ring-border">
                    <img src="{{ $data['display_img'] }}" alt="{{ $data['title'] }}" class="h-64 w-full object-cover md:h-96" />
                </div>
            @endif
        </div>
    </x-container>
</section>
