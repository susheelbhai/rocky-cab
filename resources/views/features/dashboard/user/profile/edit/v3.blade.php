{{-- Version 3 — Hero Profile (edit) --}}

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
                </div>

                <div class="mt-3 text-center md:mb-2 md:mt-0 md:text-left">
                    <h1 class="text-xl font-bold text-foreground md:text-2xl">Edit Profile</h1>
                    <span class="mt-0.5 block text-sm text-muted-foreground">Update your personal information</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-4xl px-4 pb-12 pt-24 md:pt-20">
        <div class="rounded-div border border-border bg-card p-6 md:p-8">
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-foreground">Edit Profile</h3>
                    <span class="mt-1 block text-sm text-muted-foreground">Update your personal information</span>
                </div>
                <a href="{{ route('profile.show') }}" class="cursor-pointer rounded-button border border-border px-3 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground">
                    Cancel
                </a>
            </div>
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="grid grid-cols-12 content-start gap-4">
                        <x-form.element.input1 name="name" label="Full Name" type="text" required="required" :value="$user->name" div="1" />
                        <x-form.element.input1 name="email" label="Email Address" type="email" required="required" :value="$user->email" div="1" />
                        <x-form.element.input1 name="phone" label="Phone Number" type="tel" :value="$user->phone" div="1" />
                    </div>
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.element.input1 name="profile_pic" label="Profile Picture" type="image" :value="$user->profile_pic" div="1" />
                    </div>
                </div>
                <div class="mt-5 flex gap-3 border-t border-border pt-5">
                    <button type="submit" class="cursor-pointer rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        Save Changes
                    </button>
                    <a href="{{ route('profile.show') }}" class="cursor-pointer rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted">
                        Discard
                    </a>
                </div>
            </form>
        </div>

        @include('features.dashboard.partials.contact-change-confirm', [
            'confirmRoute' => 'profile.confirm-contact-change',
            'cancelRoute' => 'profile.cancel-contact-change',
            'resendRoute' => 'profile.resend-contact-change',
        ])
    </div>
</div>
