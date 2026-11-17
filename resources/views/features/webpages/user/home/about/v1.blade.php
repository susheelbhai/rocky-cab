<section id="about" class="bg-background py-20 md:py-28">
    <x-container class="grid items-center gap-12 px-4 md:grid-cols-2">
        {{-- Image --}}
        <div class="relative">
            <div class="absolute -inset-4 rounded-div bg-primary/5 blur-2xl"></div>
            <img
                src="{{ $data?->about_image }}"
                alt="About"
                width="800"
                height="600"
                class="relative w-full rounded-div shadow-lg ring-1 ring-border"
            />
        </div>

        {{-- Content --}}
        <div>
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">About Us</span>
            <h2 class="mt-4 mb-4 text-3xl leading-tight font-bold md:text-4xl lg:text-5xl">
                {{ $data?->about_heading }}
            </h2>
            <div class="prose prose-sm max-w-none text-muted-foreground md:prose-base prose-p:mb-3 prose-li:text-muted-foreground">
                {!! $data?->about_description !!}
            </div>

            {{-- Credential badges from controller --}}
            @if(!empty($heroData['highlights']))
            <div class="mt-6 flex flex-wrap gap-3">
                @foreach($heroData['highlights'] as $item)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary/10 px-3 py-1.5 text-xs font-medium text-primary">
                    {{ $item['label'] }}
                </span>
                @endforeach
            </div>
            @endif
        </div>
    </x-container>
</section>
