{{-- v2 — per app: a centered branded card (app name as title), both QRs in a row, store buttons below. --}}
<x-container class="py-12 text-foreground">
    <div class="mx-auto max-w-2xl text-center">
        <h1 class="text-3xl font-bold">Take Us With You</h1>
        <div class="mt-3 text-muted-foreground">
            Scan a QR code to install on your device, or tap a store button.
        </div>
    </div>

    <div class="mt-10 flex flex-col items-center gap-8">
        @forelse ($apps as $app)
            <div class="w-full max-w-3xl rounded-div border border-border bg-card p-8 text-center sm:p-10">
                @if (count($apps) > 1)
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                    </div>
                    <h2 class="mt-4 text-xl font-semibold">{{ $app['name'] }}</h2>
                @endif

                <div class="mt-6 flex flex-wrap items-start justify-center gap-10">
                    @if (! empty($app['play_store']))
                        @relativeInclude('_qr', ['value' => $app['play_store'], 'label' => 'Android'])
                    @endif
                    @if (! empty($app['app_store']))
                        @relativeInclude('_qr', ['value' => $app['app_store'], 'label' => 'iOS'])
                    @endif
                </div>

                <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @if (! empty($app['play_store']))
                        <a href="{{ $app['play_store'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-5 py-3 font-medium text-primary-foreground hover:bg-primary/90 sm:w-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                            Get it on Google Play
                        </a>
                    @endif
                    @if (! empty($app['app_store']))
                        <a href="{{ $app['app_store'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-background px-5 py-3 font-medium text-foreground hover:bg-muted sm:w-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/><path d="M10 2c1 .5 2 2 2 5"/></svg>
                            Download on the App Store
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="w-full max-w-3xl rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                App download links are not available yet.
            </div>
        @endforelse
    </div>
</x-container>
