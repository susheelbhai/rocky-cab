{{-- Blog Detail Content v3 — Card-wrapped sections with dividers --}}
<div class="space-y-8">
    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <p class="text-lg leading-relaxed text-muted-foreground md:text-xl">
            {{ $data['short_description'] }}
        </p>
    </div>

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description1'] !!}
        </div>
    </div>

    @if (!empty($data['highlighted_text1']))
        <div class="rounded-div bg-primary/5 p-6 ring-1 ring-primary/20 md:p-8">
            <div class="flex gap-4">
                <div class="w-1 shrink-0 rounded-full bg-primary"></div>
                <p class="text-lg font-medium italic text-foreground/80 md:text-xl">
                    {{ $data['highlighted_text1'] }}
                </p>
            </div>
        </div>
    @endif

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description2'] !!}
        </div>
    </div>

    @if (!empty($data['highlighted_text2']))
        <div class="rounded-div bg-accent/5 p-6 ring-1 ring-accent/20 md:p-8">
            <div class="flex gap-4">
                <div class="w-1 shrink-0 rounded-full bg-accent"></div>
                <p class="text-lg font-medium italic text-foreground/80 md:text-xl">
                    {{ $data['highlighted_text2'] }}
                </p>
            </div>
        </div>
    @endif

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-4 prose-p:leading-relaxed prose-headings:font-bold md:prose-lg">
            {!! $data['long_description3'] !!}
        </div>
    </div>
</div>
