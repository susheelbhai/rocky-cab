{{-- Blog Detail Content v2 — Magazine style with drop cap and pull quotes --}}
<div>
    <p class="text-xl font-light leading-relaxed text-foreground/70 first-letter:float-left first-letter:mr-3 first-letter:text-6xl first-letter:font-black first-letter:text-primary md:text-2xl">
        {{ $data['short_description'] }}
    </p>

    <div class="mt-12 space-y-10">
        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg">
            {!! $data['long_description1'] !!}
        </div>

        @if (!empty($data['highlighted_text1']))
            <div class="relative my-10 py-8">
                <div class="absolute left-0 top-0 text-6xl font-black leading-none text-primary/10">&ldquo;</div>
                <p class="pl-8 text-xl font-medium italic leading-relaxed text-foreground/80 md:text-2xl">
                    {{ $data['highlighted_text1'] }}
                </p>
                <div class="mt-4 ml-8 h-1 w-16 rounded-full bg-primary/30"></div>
            </div>
        @endif

        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg">
            {!! $data['long_description2'] !!}
        </div>

        @if (!empty($data['highlighted_text2']))
            <div class="relative my-10 py-8">
                <div class="absolute left-0 top-0 text-6xl font-black leading-none text-accent/10">&ldquo;</div>
                <p class="pl-8 text-xl font-medium italic leading-relaxed text-foreground/80 md:text-2xl">
                    {{ $data['highlighted_text2'] }}
                </p>
                <div class="mt-4 ml-8 h-1 w-16 rounded-full bg-accent/30"></div>
            </div>
        @endif

        <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-[1.8] prose-headings:font-bold md:prose-lg">
            {!! $data['long_description3'] !!}
        </div>
    </div>
</div>
