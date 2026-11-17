{{-- Version 4 — Wide Card Profile (edit) --}}

<div class="bg-gradient-to-br from-background via-background to-muted/20 py-8 sm:py-12">
    <div class="mx-auto max-w-5xl px-4">
        <div class="mb-8 text-center">
            <span class="mb-3 inline-flex items-center rounded-full bg-primary/10 px-4 py-1.5 text-xs font-medium uppercase tracking-wide text-primary">
                Account Settings
            </span>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Edit Profile</h1>
            <span class="mx-auto mt-2 block max-w-2xl text-sm text-muted-foreground sm:text-base">
                Update your name, email and other profile details.
            </span>
        </div>

        <div class="overflow-hidden rounded-div bg-card shadow-sm ring-1 ring-border">
            <div class="p-6 sm:p-8 lg:p-10">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-12 gap-4">
                        <x-form.element.input1 name="name" label="Full Name" type="text" required="required" :value="$user->name" div="2" />
                        <x-form.element.input1 name="email" label="Email Address" type="email" required="required" :value="$user->email" div="2" />
                        <x-form.element.input1 name="phone" label="Phone Number" type="tel" :value="$user->phone" div="2" />
                        <x-form.element.input1 name="profile_pic" label="Profile Picture" type="image" :value="$user->profile_pic" div="2" />
                    </div>
                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Save Changes
                        </button>
                        <a href="{{ route('profile.show') }}" class="cursor-pointer rounded-button border border-border bg-card px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

        @include('features.dashboard.partials.contact-change-confirm', [
            'confirmRoute' => 'profile.confirm-contact-change',
            'cancelRoute' => 'profile.cancel-contact-change',
            'resendRoute' => 'profile.resend-contact-change',
        ])
    </div>
</div>
