{{-- v1 — per app: a titled section, then two side-by-side cards (QR above a full-width store button). --}}
<x-container class="py-12 text-foreground">
    <div class="mx-auto max-w-2xl text-center">
        <h1 class="text-3xl font-bold">Get the App</h1>
        <div class="mt-3 text-muted-foreground">
            Scan a QR code with your phone camera or tap a button below to download.
        </div>
    </div>

    @forelse ($apps as $app)
        <section class="mt-12">
            @if (count($apps) > 1)
                <h2 class="text-center text-xl font-semibold">{{ $app['name'] }}</h2>
            @endif
            <div class="mx-auto mt-6 grid max-w-3xl gap-8 sm:grid-cols-2">
                @if (! empty($app['play_store']))
                    <div class="flex flex-col items-center gap-6 rounded-div border border-border bg-card p-6">
                        @relativeInclude('_qr', ['value' => $app['play_store'], 'label' => 'Scan for Android'])
                        <a href="{{ $app['play_store'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-3 font-medium text-primary-foreground hover:bg-primary/90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                            Get it on Google Play
                        </a>
                    </div>
                @endif

                @if (! empty($app['app_store']))
                    <div class="flex flex-col items-center gap-6 rounded-div border border-border bg-card p-6">
                        @relativeInclude('_qr', ['value' => $app['app_store'], 'label' => 'Scan for iOS'])
                        <a href="{{ $app['app_store'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-3 font-medium text-primary-foreground hover:bg-primary/90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/><path d="M10 2c1 .5 2 2 2 5"/></svg>
                            Download on the App Store
                        </a>
                    </div>
                @endif
            </div>
        </section>
    @empty
        <div class="mt-10 rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
            App download links are not available yet.
        </div>
    @endforelse
</x-container>
