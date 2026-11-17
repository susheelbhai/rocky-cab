{{-- Blog Detail Content v1 — Prose with highlighted blockquotes --}}
<div>
    <p class="text-lg leading-relaxed text-muted-foreground md:text-xl">{{ $data['short_description'] }}</p>

    <div class="mt-10 space-y-8">
        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description1'] !!}
        </div>

        @if (!empty($data['highlighted_text1']))
            <blockquote class="border-l-4 border-primary bg-primary/5 py-4 pl-6 pr-4 text-lg font-medium italic text-foreground/80 md:text-xl">
                {{ $data['highlighted_text1'] }}
            </blockquote>
        @endif

        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description2'] !!}
        </div>

        @if (!empty($data['highlighted_text2']))
            <blockquote class="border-l-4 border-accent bg-accent/5 py-4 pl-6 pr-4 text-lg font-medium italic text-foreground/80 md:text-xl">
                {{ $data['highlighted_text2'] }}
            </blockquote>
        @endif

        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description3'] !!}
        </div>
    </div>
</div>
