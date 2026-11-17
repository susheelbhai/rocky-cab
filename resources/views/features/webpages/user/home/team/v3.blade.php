@if(!empty($team) && count($team) > 0)
<section id="team" class="bg-muted/30 py-20 md:py-28">
    <x-container class="px-6 md:px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-bold uppercase tracking-widest text-primary">Our Team</span>
            <h2 class="mt-3 text-3xl font-black tracking-tight md:text-4xl">The People Behind Your Care</h2>
        </div>

        <div class="flex flex-wrap justify-center gap-10">
            @foreach($team as $member)
                @php
                    $memberImage = data_get($member, 'image_converted.small') ?: data_get($member, 'image');
                    $memberImageUrl = $memberImage
                        ? (\Illuminate\Support\Str::startsWith($memberImage, ['http://', 'https://', '//']) ? $memberImage : asset($memberImage))
                        : null;
                @endphp
                <div class="group flex flex-col items-center text-center">
                    <div class="relative mb-4">
                        <div class="absolute -inset-1 rounded-full bg-primary/20 blur-sm transition-all group-hover:bg-primary/30"></div>
                        @if($memberImageUrl)
                            <img
                                src="{{ $memberImageUrl }}"
                                alt="{{ $member->name }}"
                                class="relative h-28 w-28 rounded-full object-cover ring-3 ring-card shadow-md md:h-36 md:w-36"
                            />
                        @endif
                    </div>
                    <h3 class="text-lg font-bold">{{ $member->name }}</h3>
                    <p class="text-sm text-primary">{{ $member->designation }}</p>
                </div>
            @endforeach
        </div>
    </x-container>
</section>
@endif
