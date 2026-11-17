{{-- Version 1 — Centered Card Profile (edit) --}}

<div class="flex min-h-[60vh] items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="rounded-div border border-border bg-card shadow-sm">
            <div class="flex flex-col items-center border-b border-border px-6 pb-6 pt-8">
                <h2 class="text-xl font-semibold text-foreground">Edit Profile</h2>
                <span class="mt-1 block text-sm text-muted-foreground">Update your personal information</span>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="px-6 py-5">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-12 gap-4">
                    <x-form.element.input1 name="name" label="Name" type="text" required="required" :value="$user->name" div="1" />
                    <x-form.element.input1 name="email" label="Email" type="email" required="required" :value="$user->email" div="1" />
                    <x-form.element.input1 name="phone" label="Phone" type="tel" :value="$user->phone" div="1" />
                    <x-form.element.input1 name="profile_pic" label="Profile Picture" type="image" :value="$user->profile_pic" div="1" />
                </div>
                <div class="mt-5 flex gap-3">
                    <button type="submit" class="flex-1 cursor-pointer rounded-button bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90">
                        Save Changes
                    </button>
                    <a href="{{ route('profile.show') }}" class="flex flex-1 cursor-pointer items-center justify-center rounded-button border border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-colors hover:bg-muted">
                        Cancel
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
