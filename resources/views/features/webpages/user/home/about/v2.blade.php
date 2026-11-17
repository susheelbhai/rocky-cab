<section id="about" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-4xl text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">About Us</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-5xl">
                {{ $data?->about_heading }}
            </h2>
            <div class="mx-auto mt-6 max-w-2xl prose prose-base text-muted-foreground prose-p:leading-relaxed md:prose-lg">
                {!! $data?->about_description !!}
            </div>

            @if($data?->about_image)
                <div class="mt-10">
                    <img
                        src="{{ $data->about_image }}"
                        alt="About"
                        class="mx-auto w-full max-w-2xl rounded-div shadow-lg"
                    />
                </div>
            @endif
        </div>
    </x-container>
</section>
