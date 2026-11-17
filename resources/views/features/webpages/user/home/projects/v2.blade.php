@if(!empty($projects) && count($projects) > 0)
<section id="projects" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Our Projects</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">Latest Case Studies</h2>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($projects as $project)
                <div class="group overflow-hidden rounded-div ring-1 ring-border transition hover:shadow-lg">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ $project->image ?? asset('images/no-image.svg') }}" alt="{{ $project->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                    <div class="bg-card p-5">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-primary">{{ $project->category }}</span>
                        <h3 class="mt-1 text-lg font-bold">{{ $project->title }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
