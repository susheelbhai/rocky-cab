{{-- v3 — per app: split layout, app name in heading, left copy + stacked store buttons, right QRs stacked. --}}
<x-container class="py-12 text-foreground">
    <div class="flex flex-col gap-8">
        @forelse ($apps as $app)
            <div class="grid items-center gap-10 rounded-div border border-border bg-card p-8 sm:p-10 md:grid-cols-2">
                <div>
                    <div class="text-sm font-semibold uppercase tracking-wide text-primary">Mobile App</div>
                    <h2 class="mt-2 text-2xl font-bold">{{ count($apps) > 1 ? $app['name'] : 'Get the App' }}</h2>
                    <div class="mt-3 text-muted-foreground">
                        Download for a faster experience. Tap a button to install, or scan a QR code with your phone.
                    </div>

                    <div class="mt-6 flex flex-col gap-3 sm:max-w-xs">
                        @if (! empty($app['play_store']))
                            <a href="{{ $app['play_store'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-5 py-3 font-medium text-primary-foreground hover:bg-primary/90">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 3 20 12 6 21 6 3"/></svg>
                                Get it on Google Play
                            </a>
                        @endif
                        @if (! empty($app['app_store']))
                            <a href="{{ $app['app_store'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-background px-5 py-3 font-medium text-foreground hover:bg-muted">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/><path d="M10 2c1 .5 2 2 2 5"/></svg>
                                Download on the App Store
                            </a>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-start justify-center gap-8 md:justify-end">
                    @if (! empty($app['play_store']))
                        @relativeInclude('_qr', ['value' => $app['play_store'], 'label' => 'Scan for Android', 'size' => 150])
                    @endif
                    @if (! empty($app['app_store']))
                        @relativeInclude('_qr', ['value' => $app['app_store'], 'label' => 'Scan for iOS', 'size' => 150])
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                App download links are not available yet.
            </div>
        @endforelse
    </div>
</x-container>
