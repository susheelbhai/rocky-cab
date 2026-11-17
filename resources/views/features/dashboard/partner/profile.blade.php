<x-layout.partner.app>
    <x-slot name="head">
        <title>Profile settings - {{ config('app.name') }}</title>
    </x-slot>

    @php
        $settingsNavItems = [
            ['label' => 'Profile', 'href' => route('partner.profile.edit'), 'active' => true],
            ['label' => 'Password', 'href' => route('partner.password.edit'), 'active' => false],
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
                <h2 class="text-lg font-medium text-foreground">Profile information</h2>
                <p class="text-sm text-muted-foreground mt-1">Update your name, email and profile photo</p>

                <div class="mt-5 w-full max-w-lg">
                    <form method="POST" action="{{ route('partner.profile.update', $data->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-4">
                            <div class="grid gap-2">
                                <label for="name" class="text-sm font-medium">Name</label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name', $data['name']) }}"
                                    required
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('name')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-2">
                                <label for="email" class="text-sm font-medium">Email</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email', $data['email']) }}"
                                    required
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('email')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-2">
                                <label for="phone" class="text-sm font-medium">Phone</label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="number"
                                    value="{{ old('phone', $data['phone']) }}"
                                    required
                                    class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                                />
                                @error('phone')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-2">
                                <label for="profile_pic" class="text-sm font-medium">Profile Photo</label>
                                @if (!empty($data['profile_pic']))
                                    <img src="{{ asset($data['profile_pic']) }}" alt="Profile" class="h-16 w-16 rounded-div object-cover" />
                                @endif
                                <input
                                    id="profile_pic"
                                    name="profile_pic"
                                    type="file"
                                    accept="image/*"
                                    class="h-10 w-full cursor-pointer rounded-div border border-input bg-input-bg px-3 py-1.5 text-sm text-input-text outline-none"
                                />
                                @error('profile_pic')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-xs outline-none transition-[color,box-shadow] hover:bg-primary/90 disabled:pointer-events-none disabled:opacity-50"
                            >
                                Save profile
                            </button>
                        </div>
                    </form>

                    @include('features.dashboard.partials.contact-change-confirm', [
                        'confirmRoute' => 'partner.profile.confirm-contact-change',
                        'cancelRoute' => 'partner.profile.cancel-contact-change',
                        'resendRoute' => 'partner.profile.resend-contact-change',
                    ])
                </div>
            </div>
        </div>
    </div>

</x-layout.partner.app>
