{{-- Version 3 — Hero Profile (view) --}}

<div class="w-full">
    <div class="relative">
        <div class="h-48 w-full bg-gradient-to-br from-primary/80 via-primary/60 to-accent/40 md:h-56"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, currentColor 1px, transparent 0); background-size: 32px 32px;"></div>

        <div class="absolute inset-x-0 bottom-0 translate-y-1/2">
            <div class="mx-auto flex max-w-4xl flex-col items-center px-4 md:flex-row md:items-end md:gap-6">
                <div class="relative">
                    @if($user->profile_pic)
                        <img src="{{ $user->profile_pic }}" alt="" class="h-28 w-28 rounded-full border-4 border-card object-cover shadow-lg md:h-32 md:w-32" />
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-full border-4 border-card bg-primary/10 shadow-lg md:h-32 md:w-32">
                            <svg class="h-12 w-12 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                    @endif
                    @if($user->email_verified_at)
                        <div class="absolute -bottom-1 -right-1 rounded-full bg-card p-0.5">
                            <svg class="h-6 w-6 text-success" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    @endif
                </div>

                <div class="mt-3 text-center md:mb-2 md:mt-0 md:text-left">
                    <h1 class="text-xl font-bold text-foreground md:text-2xl">{{ $user->name }}</h1>
                    <span class="mt-0.5 block text-sm text-muted-foreground">{{ $user->email }}</span>
                </div>

                <div class="hidden md:ml-auto md:mb-2 md:block">
                    <a href="{{ route('profile.edit') }}" class="flex cursor-pointer items-center gap-2 rounded-button bg-card px-4 py-2 text-sm font-medium text-foreground shadow-sm ring-1 ring-border transition-all hover:bg-muted">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 pb-12 pt-24 md:pt-20">
        <div class="mb-6 flex justify-center md:hidden">
            <a href="{{ route('profile.edit') }}" class="flex cursor-pointer items-center gap-2 rounded-button bg-primary px-5 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Edit Profile
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-div border border-border bg-card p-5 transition-all hover:shadow-md">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Full Name</span>
                <span class="mt-1 block truncate text-sm font-semibold text-foreground">{{ $user->name }}</span>
            </div>

            <div class="rounded-div border border-border bg-card p-5 transition-all hover:shadow-md">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </div>
                <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Email</span>
                <span class="mt-1 block truncate text-sm font-semibold text-foreground">{{ $user->email }}</span>
            </div>

            <div class="rounded-div border border-border bg-card p-5 transition-all hover:shadow-md">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                    </svg>
                </div>
                <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Phone</span>
                <span class="mt-1 block truncate text-sm font-semibold text-foreground">{{ $user->phone ?: 'Not added' }}</span>
            </div>

            <div class="rounded-div border border-border bg-card p-5 transition-all hover:shadow-md">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-primary/10 text-primary">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
                <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Member Since</span>
                <span class="mt-1 block truncate text-sm font-semibold text-foreground">{{ $user->created_date }}</span>
            </div>
        </div>

        <div class="mt-6 rounded-div border border-border bg-card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-foreground">Account Status</h3>
                    <span class="mt-1 block text-sm text-muted-foreground">Your account verification and security details</span>
                </div>
                @if($user->email_verified_at)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-3 py-1.5 text-xs font-semibold text-success">
                        <svg class="h-3.5 w-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Verified Account
                    </span>
                @elseif(!empty($mustVerifyEmail))
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="cursor-pointer inline-flex items-center gap-1.5 rounded-button bg-warning/10 px-3 py-1.5 text-xs font-semibold text-warning transition-colors hover:bg-warning/20">
                            Verify Email
                        </button>
                    </form>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-3 py-1.5 text-xs font-semibold text-warning">
                        Unverified
                    </span>
                @endif
            </div>
        </div>

        @include('features.dashboard.partials.contact-change-confirm', [
            'confirmRoute' => 'profile.confirm-contact-change',
            'cancelRoute' => 'profile.cancel-contact-change',
            'resendRoute' => 'profile.resend-contact-change',
        ])
    </div>
</div>
