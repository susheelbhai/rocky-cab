<section id="newsletter" class="border-y border-border bg-card py-14 md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="flex flex-col items-center gap-6 md:flex-row md:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-primary/10">
                    {{-- Mail icon --}}
                    <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold">Subscribe to our Newsletter</h3>
                    <p class="text-sm text-muted-foreground">Get updates and tips delivered to your inbox.</p>
                </div>
            </div>
            <form action="{{ route('newsletter') }}" method="POST" class="flex w-full gap-2 md:w-auto">
                @csrf
                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email"
                    class="w-full rounded-button border border-border bg-background px-4 py-2.5 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary md:w-64"
                />
                <button type="submit" class="cursor-pointer shrink-0 rounded-button bg-primary px-5 py-2.5 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
                    Subscribe
                </button>
            </form>
        </div>
        @error('email')
            <p class="mt-2 text-center text-sm text-red-500 md:text-left">{{ $message }}</p>
        @enderror
    </x-container>
</section>
