{{-- Version 4 — Wide Card Profile (view) --}}

<div class="bg-gradient-to-br from-background via-background to-muted/20 py-8 sm:py-12">
    <div class="mx-auto max-w-5xl px-4">
        <div class="mb-8 text-center">
            <span class="mb-3 inline-flex items-center rounded-full bg-primary/10 px-4 py-1.5 text-xs font-medium uppercase tracking-wide text-primary">
                Account Settings
            </span>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Your Profile</h1>
            <span class="mx-auto mt-2 block max-w-2xl text-sm text-muted-foreground sm:text-base">
                View your profile details. Click edit to make changes.
            </span>
        </div>

        <div class="overflow-hidden rounded-div bg-card shadow-sm ring-1 ring-border">
            <div class="p-6 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <div class="flex flex-col items-center space-y-4 lg:col-span-1">
                        @if($user->profile_pic)
                            <img src="{{ $user->profile_pic }}" class="h-32 w-32 rounded-full object-cover ring-4 ring-primary/10" alt="" />
                        @else
                            <div class="flex h-32 w-32 items-center justify-center rounded-full bg-gradient-to-br from-primary/20 to-primary/5 ring-4 ring-primary/10">
                                <span class="text-4xl font-bold text-primary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div class="text-center">
                            <h2 class="text-xl font-semibold">{{ $user->name }}</h2>
                            <span class="block text-sm text-muted-foreground">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="space-y-6 lg:col-span-2">
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div class="rounded-div bg-muted/50 p-4">
                                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">Full Name</span>
                                <span class="block text-base font-medium text-foreground">{{ $user->name }}</span>
                            </div>
                            <div class="rounded-div bg-muted/50 p-4">
                                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">Email Address</span>
                                <span class="block break-all text-base font-medium text-foreground">{{ $user->email }}</span>
                            </div>
                            <div class="rounded-div bg-muted/50 p-4">
                                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">Phone Number</span>
                                <span class="block text-base font-medium text-foreground">
                                    {{ $user->phone ?: 'Not added' }}
                                </span>
                            </div>
                            <div class="rounded-div bg-muted/50 p-4">
                                <span class="mb-2 block text-xs font-semibold uppercase tracking-wide text-muted-foreground">Account Status</span>
                                <div class="flex items-center gap-2">
                                    <span class="inline-block h-2 w-2 rounded-full {{ $user->email_verified_at ? 'bg-success' : 'bg-warning' }}"></span>
                                    <span class="text-base font-medium text-foreground">{{ $user->email_verified_at ? 'Verified' : 'Unverified' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-4">
                            <a href="{{ route('profile.edit') }}" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                                Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @include('features.dashboard.partials.contact-change-confirm', [
            'confirmRoute' => 'profile.confirm-contact-change',
            'cancelRoute' => 'profile.cancel-contact-change',
            'resendRoute' => 'profile.resend-contact-change',
        ])

        @if (!empty($mustVerifyEmail) && is_null($user->email_verified_at))
            <div class="mt-6 rounded-div border border-warning/30 bg-warning/10 p-4">
                <span class="block text-sm font-medium text-warning">
                    Your email address is unverified.
                    <form method="POST" action="{{ route('verification.send') }}" class="inline">
                        @csrf
                        <button type="submit" class="cursor-pointer font-semibold underline underline-offset-2">
                            Click here to resend the verification email.
                        </button>
                    </form>
                </span>
                @if (session('status') === 'verification-link-sent')
                    <span class="mt-2 block text-sm font-medium text-success">
                        A new verification link has been sent to your email address.
                    </span>
                @endif
            </div>
        @endif
    </div>
</div>
