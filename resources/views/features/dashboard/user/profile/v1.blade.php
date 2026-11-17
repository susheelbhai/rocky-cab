{{-- Version 1 — Centered Card Profile (view) --}}

<div class="flex min-h-[60vh] items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="rounded-div border border-border bg-card shadow-sm">
            <div class="flex flex-col items-center border-b border-border px-6 pb-6 pt-8">
                <div class="relative">
                    @if($user->profile_pic)
                        <img src="{{ $user->profile_pic }}" alt="" class="h-24 w-24 rounded-full object-cover ring-4 ring-primary/10" />
                    @else
                        <div class="flex h-24 w-24 items-center justify-center rounded-full bg-primary/10 ring-4 ring-primary/5">
                            <svg class="h-10 w-10 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                    @endif
                    <div class="absolute -bottom-1 -right-1 flex h-7 w-7 items-center justify-center rounded-full bg-primary shadow-md">
                        <svg class="h-3.5 w-3.5 text-primary-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                        </svg>
                    </div>
                </div>
                <h2 class="mt-4 text-xl font-semibold text-foreground">{{ $user->name }}</h2>
                <span class="mt-1 block text-sm text-muted-foreground">{{ $user->email }}</span>
            </div>

            <div class="px-6 py-5">
                <div class="space-y-4">
                    <div class="flex items-center gap-3 rounded-div bg-muted/30 px-4 py-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Full Name</span>
                            <span class="mt-0.5 block truncate text-sm font-medium text-foreground">{{ $user->name }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-div bg-muted/30 px-4 py-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Email</span>
                            <span class="mt-0.5 block truncate text-sm font-medium text-foreground">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-div bg-muted/30 px-4 py-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Phone</span>
                            <span class="mt-0.5 block truncate text-sm font-medium text-foreground">{{ $user->phone ?: 'Not added' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 rounded-div bg-muted/30 px-4 py-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Member Since</span>
                            <span class="mt-0.5 block truncate text-sm font-medium text-foreground">{{ $user->created_date }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('profile.edit') }}" class="flex w-full cursor-pointer items-center justify-center rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        @include('features.dashboard.partials.contact-change-confirm', [
            'confirmRoute' => 'profile.confirm-contact-change',
            'cancelRoute' => 'profile.cancel-contact-change',
            'resendRoute' => 'profile.resend-contact-change',
        ])
    </div>
</div>
