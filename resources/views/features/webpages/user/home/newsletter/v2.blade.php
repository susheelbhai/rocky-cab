<section id="newsletter" class="bg-primary py-16 text-primary-foreground md:py-20">
    <x-container class="px-6 md:px-4">
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-2xl font-black md:text-3xl">Stay Updated</h2>
            <p class="mt-2 text-sm text-primary-foreground/70">Get updates and tips delivered to your inbox.</p>
            <form action="{{ route('newsletter') }}" method="POST" class="mt-6 flex gap-2">
                @csrf
                <input
                    type="email"
                    name="email"
                    placeholder="Your email"
                    class="flex-1 rounded-button border-0 bg-primary-foreground/10 px-4 py-3 text-sm text-primary-foreground placeholder:text-primary-foreground/50 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-primary-foreground/30"
                />
                <button type="submit" class="cursor-pointer rounded-button bg-white px-6 py-3 text-sm font-bold text-primary transition hover:bg-white/90">
                    Subscribe
                </button>
            </form>
            @error('email')
                <p class="mt-2 text-sm text-red-200">{{ $message }}</p>
            @enderror
        </div>
    </x-container>
</section>
