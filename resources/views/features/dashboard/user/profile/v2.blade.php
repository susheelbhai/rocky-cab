{{-- Version 2 — Split Panel Profile (view) --}}

@php
    $profilePicUrl = $user->profile_pic;
    $hasCustomPic = filled($profilePicUrl) && ! str_contains((string) $profilePicUrl, 'avatar.svg');
@endphp

<div class="mx-auto w-full max-w-5xl px-4 py-10">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
        <div class="md:col-span-4">
            <div class="rounded-div border border-border bg-card p-6">
                <div class="flex flex-col items-center text-center">
                    @if($hasCustomPic)
                        <img src="{{ $profilePicUrl }}" alt="" class="h-28 w-28 rounded-full object-cover ring-4 ring-primary/10" />
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-full bg-primary/10 ring-4 ring-primary/5">
                            <svg class="h-12 w-12 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                    @endif
                    <h2 class="mt-4 text-lg font-semibold text-foreground">{{ $user->name }}</h2>
                    <span class="mt-1 block text-sm text-muted-foreground">{{ $user->email }}</span>

                    <div class="mt-3">
                        @if($user->email_verified_at)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-success/10 px-3 py-1 text-xs font-medium text-success">
                                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                Verified
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-warning/10 px-3 py-1 text-xs font-medium text-warning">
                                <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                Unverified
                            </span>
                        @endif
                    </div>
                </div>

                <div class="mt-6 border-t border-border pt-5">
                    <a href="{{ route('profile.edit') }}" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="md:col-span-8 space-y-4">
            <div class="rounded-div border border-border bg-card p-6">
                <h3 class="mb-5 text-base font-semibold text-foreground">Personal Information</h3>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="rounded-div border border-border/50 bg-muted/20 p-4">
                        <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Full Name</span>
                        <span class="mt-2 block text-sm font-medium text-foreground">{{ $user->name }}</span>
                    </div>
                    <div class="rounded-div border border-border/50 bg-muted/20 p-4">
                        <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Email Address</span>
                        <span class="mt-2 block text-sm font-medium text-foreground">{{ $user->email }}</span>
                    </div>
                    <div class="rounded-div border border-border/50 bg-muted/20 p-4">
                        <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Phone Number</span>
                        <span class="mt-2 block text-sm font-medium text-foreground">{{ $user->phone ?: 'Not added' }}</span>
                    </div>
                    <div class="rounded-div border border-border/50 bg-muted/20 p-4">
                        <span class="block text-xs font-medium uppercase tracking-wide text-muted-foreground">Member Since</span>
                        <span class="mt-2 block text-sm font-medium text-foreground">{{ $user->created_date }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-div border border-border bg-card p-6">
                <h3 class="mb-4 text-base font-semibold text-foreground">Account Security</h3>
                <div class="flex items-center justify-between rounded-div bg-muted/30 px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary/10">
                            <svg class="h-4 w-4 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-sm font-medium text-foreground">Email Verification</span>
                            <span class="block text-xs text-muted-foreground">
                                {{ $user->email_verified_at ? 'Your email is verified' : 'Your email is not verified' }}
                            </span>
                        </div>
                    </div>
                    @if(!empty($mustVerifyEmail) && !$user->email_verified_at)
                        <form method="POST" action="{{ route('verification.send') }}">
                            @csrf
                            <button type="submit" class="cursor-pointer rounded-button bg-warning/10 px-3 py-1.5 text-xs font-medium text-warning transition-colors hover:bg-warning/20">
                                Verify Now
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @include('features.dashboard.partials.contact-change-confirm', [
        'confirmRoute' => 'profile.confirm-contact-change',
        'cancelRoute' => 'profile.cancel-contact-change',
        'resendRoute' => 'profile.resend-contact-change',
    ])
</div>
