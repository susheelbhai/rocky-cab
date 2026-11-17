@if(!empty($team) && count($team) > 0)
<section id="team" class="bg-background py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Our Team</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">Meet Our Experts</h2>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($team as $member)
                @php
                    $memberImage = data_get($member, 'image_converted.small') ?: data_get($member, 'image');
                    $memberImageUrl = $memberImage
                        ? (\Illuminate\Support\Str::startsWith($memberImage, ['http://', 'https://', '//']) ? $memberImage : asset($memberImage))
                        : null;
                @endphp
                <div class="group overflow-hidden rounded-div ring-1 ring-border transition-all hover:shadow-lg hover:ring-primary/30">
                    <div class="relative h-56 overflow-hidden bg-primary/5">
                        @if($memberImageUrl)
                            <img
                                src="{{ $memberImageUrl }}"
                                alt="{{ $member->name }}"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            />
                        @endif
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="text-base font-bold">{{ $member->name }}</h3>
                        <p class="mt-1 text-sm text-primary">{{ $member->designation }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
