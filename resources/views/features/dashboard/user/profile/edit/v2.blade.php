{{-- Version 2 — Split Panel Profile (edit) --}}

@php
    $profilePicUrl = $user->profile_pic;
    $hasCustomPic = filled($profilePicUrl) && ! str_contains((string) $profilePicUrl, 'avatar.svg');
@endphp

<div class="mx-auto w-full max-w-5xl px-4 py-10">
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 gap-6 md:grid-cols-12">
            <div class="md:col-span-4">
                <div class="rounded-div border border-border bg-card p-6">
                    <x-form.element.input1 name="profile_pic" label="Profile Picture" type="image" :value="$hasCustomPic ? $profilePicUrl : ''" div="1" />
                    <div class="mt-4 text-center">
                        <h2 class="text-lg font-semibold text-foreground">{{ $user->name }}</h2>
                        <span class="mt-1 block text-sm text-muted-foreground">{{ $user->email }}</span>
                    </div>
                    <div class="mt-6 border-t border-border pt-5">
                        <a href="{{ route('profile.show') }}" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted">
                            Cancel Editing
                        </a>
                    </div>
                </div>
            </div>

            <div class="md:col-span-8">
                <div class="rounded-div border border-border bg-card p-6">
                    <h3 class="mb-5 text-base font-semibold text-foreground">Edit Profile</h3>
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.element.input1 name="name" label="Full Name" type="text" required="required" :value="$user->name" div="2" />
                        <x-form.element.input1 name="email" label="Email" type="email" required="required" :value="$user->email" div="2" />
                        <x-form.element.input1 name="phone" label="Phone" type="tel" :value="$user->phone" div="2" />
                    </div>
                    <div class="mt-5 flex gap-3">
                        <button type="submit" class="cursor-pointer rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                            Save Changes
                        </button>
                        <a href="{{ route('profile.show') }}" class="cursor-pointer rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    @include('features.dashboard.partials.contact-change-confirm', [
        'confirmRoute' => 'profile.confirm-contact-change',
        'cancelRoute' => 'profile.cancel-contact-change',
        'resendRoute' => 'profile.resend-contact-change',
    ])
</div>
