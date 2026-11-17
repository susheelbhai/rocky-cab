{{-- About Story v3 — Magazine style with timeline border --}}
<section class="py-16 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-3xl">
            <div class="relative border-l-4 border-primary pl-6 md:pl-12">
                <div class="absolute -left-[0.6rem] top-0 h-4 w-4 rounded-full bg-primary"></div>
                <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                    {!! $data->para1 !!}
                </div>
            </div>

            <div class="mt-10 rounded-div bg-muted/60 p-6 md:p-10">
                <div class="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                    {!! $data->para2 !!}
                </div>
            </div>
        </div>
    </x-container>
</section>
