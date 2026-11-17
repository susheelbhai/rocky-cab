@php
    $notifyClass = $notifyClass ?? 'mx-auto w-full max-w-lg';
@endphp
@if ($newsletterUrl)
    <div class="{{ $notifyClass }}">
        <form
            action="{{ $newsletterUrl }}"
            method="POST"
            class="rounded-div flex flex-col gap-2 border border-white/12 bg-white/5 p-2 backdrop-blur-md sm:flex-row sm:gap-0"
        >
            @csrf
            <input
                type="email"
                name="email"
                required
                placeholder="{{ $notifyPlaceholder }}"
                class="min-w-0 flex-1 bg-transparent px-4 py-3.5 text-center text-[15px] text-foreground outline-none placeholder:text-muted-foreground sm:text-left"
            >
            <button
                type="submit"
                class="cursor-pointer rounded-button bg-white px-6 py-3.5 text-sm font-bold text-dark transition hover:-translate-y-0.5 hover:shadow-lg"
            >
                {{ $notifyButton }}
            </button>
        </form>
        @error('email')
            <span class="mt-2 block text-sm text-destructive">{{ $message }}</span>
        @enderror
    </div>
@endif
