@if(!empty($projects) && count($projects) > 0)
<section id="projects" class="bg-muted/30 py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Portfolio</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">Our Work</h2>
        </div>

        <div class="columns-1 gap-5 sm:columns-2 lg:columns-3">
            @foreach($projects as $project)
                <div class="mb-5 break-inside-avoid overflow-hidden rounded-div ring-1 ring-border transition hover:shadow-lg">
                    <img src="{{ $project->image ?? asset('images/no-image.svg') }}" alt="{{ $project->title }}" class="w-full object-cover" />
                    <div class="bg-card p-4">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-primary">{{ $project->category }}</span>
                        <h3 class="mt-1 text-base font-bold">{{ $project->title }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
