{{-- Contact Info + Form v1 — Two-column card (info left, form right) --}}
@php
    $appPhone = config('app.phone');
    $appEmail = config('app.email');
    $appAddress = config('app.address');
@endphp

<div class="grid gap-10 rounded-div bg-card p-6 shadow-[0_24px_60px_rgba(0,0,0,0.08)] ring-1 ring-border md:grid-cols-5 md:p-8 lg:p-10">
    <div class="space-y-6 border-b border-border pb-6 md:col-span-2 md:border-r md:border-b-0 md:pr-8 md:pb-0">
        <h2 class="text-xl font-semibold">Contact Information</h2>
        <p class="text-sm text-muted-foreground">
            Reach out to us via phone, email, or visit us during working hours.
        </p>

        <div class="space-y-4">
            <div class="flex gap-3 rounded-div bg-muted/80 p-3.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10 text-primary">📞</div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Phone</p>
                    <a href="tel:{{ $appPhone }}" class="cursor-pointer text-sm font-semibold hover:text-accent">{{ $appPhone }}</a>
                </div>
            </div>
            @if (config('app.whatsapp') && strlen(preg_replace('/\D/', '', config('app.whatsapp'))) > 2)
                <div class="flex gap-3 rounded-div bg-muted/80 p-3.5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10 text-primary">💬</div>
                    <div>
                        <div class="text-xs font-medium uppercase tracking-wide text-muted-foreground">WhatsApp</div>
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', config('app.whatsapp')) }}" class="cursor-pointer text-sm font-semibold hover:text-accent">{{ config('app.whatsapp') }}</a>
                    </div>
                </div>
            @endif
            <div class="flex gap-3 rounded-div bg-muted/80 p-3.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10 text-primary">✉</div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Email</p>
                    <x-ui.email-image-link color="174491" :font-size="14" class="text-sm font-semibold hover:text-accent" />
                </div>
            </div>
            <div class="flex gap-3 rounded-div bg-muted/80 p-3.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10 text-primary">📍</div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Address</p>
                    <p class="text-sm font-semibold whitespace-pre-line">{{ $appAddress }}</p>
                </div>
            </div>
            <div class="flex gap-3 rounded-div bg-muted/80 p-3.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-div bg-primary/10 text-primary">🕐</div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground">Working Hours</p>
                    <p class="text-sm font-semibold">{{ config('app.working_hours') ?: $data->working_hour }}</p>
                </div>
            </div>
        </div>

        <p class="pt-2 text-xs text-muted-foreground">
            We usually respond within <span class="font-semibold">24–48 business hours.</span>
        </p>
    </div>

    <div class="md:col-span-3 md:pl-6 lg:pl-10">
        <h2 class="mb-4 text-xl font-semibold">Send us a message</h2>
        <p class="mb-6 text-sm text-muted-foreground">
            Fill out the form below and we'll get back to you as soon as we can.
        </p>

        <form class="flex flex-col gap-4" action="{{ url('/contact') }}" method="post">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="rounded-div border border-border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/30" />
                    @error('name')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="rounded-div border border-border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/30" />
                    @error('email')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Phone</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required class="rounded-div border border-border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/30" />
                    @error('phone')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-1.5">
                    <label class="text-sm font-medium">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" class="rounded-div border border-border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/30" />
                    @error('subject')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-sm font-medium">Message</label>
                <textarea name="message" rows="4" class="rounded-div border border-border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-primary/30">{{ old('message') }}</textarea>
                @error('message')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <x-form.element.input1 type="recaptcha" name="g-recaptcha-response" label="" div="1" />
            <div class="pt-2">
                <button type="submit" class="cursor-pointer inline-flex w-full items-center justify-center gap-2 rounded-button bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground shadow hover:bg-primary/90 md:w-auto">
                    Submit Message
                </button>
            </div>
        </form>
    </div>
</div>
