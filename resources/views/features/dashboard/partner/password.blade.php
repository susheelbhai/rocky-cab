<x-layout.partner.app>
    <x-slot name="head">
        <title>Password settings - {{ config('app.name') }}</title>
    </x-slot>

    @php
        $settingsNavItems = [
            ['label' => 'Profile', 'href' => route('partner.profile.edit'), 'active' => false],
            ['label' => 'Password', 'href' => route('partner.password.edit'), 'active' => true],
        ];
    @endphp

    <div class="px-4 py-6">
        {{-- Page heading --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-foreground">Settings</h1>
            <p class="text-sm text-muted-foreground mt-1">Manage your profile and account settings</p>
        </div>

        {{-- Two-column layout: sidebar nav + content --}}
        <div class="grid grid-cols-1 md:grid-cols-[16rem_1fr] gap-0">
            {{-- Left sidebar navigation --}}
            <aside class="w-full md:w-64 md:border-r md:border-border md:pr-6 pb-4 md:pb-0">
                <nav class="flex flex-col space-y-1">
                    @foreach ($settingsNavItems as $item)
                        <a
                            href="{{ $item['href'] }}"
                            class="cursor-pointer inline-flex h-9 items-center px-3 text-sm transition-colors
                                {{ $item['active']
                                    ? 'bg-accent text-accent-foreground font-medium rounded-div'
                                    : 'text-muted-foreground hover:text-foreground' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </aside>

            {{-- Mobile separator --}}
            <div class="block md:hidden border-t border-border my-4"></div>

            {{-- Right content area --}}
            <div class="flex-1 p-6">
                <h2 class="text-lg font-medium text-foreground">Update password</h2>
                <p class="text-sm text-muted-foreground mt-1">Ensure your account is using a long, random password to stay secure</p>

                <div class="mt-5 w-full max-w-lg">
                    <form method="POST" action="{{ route('partner.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div class="grid gap-2">
                                <label for="current_password" class="text-sm font-medium">Current password</label>
                                <input
                                    id="current_password"
                                    name="current_password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Current password"
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('current_password')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-2">
                                <label for="password" class="text-sm font-medium">New password</label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="New password"
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('password')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-2">
                                <label for="password_confirmation" class="text-sm font-medium">Confirm password</label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Confirm password"
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('password_confirmation')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-xs outline-none transition-[color,box-shadow] hover:bg-primary/90 disabled:pointer-events-none disabled:opacity-50"
                            >
                                Save password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-layout.partner.app>
