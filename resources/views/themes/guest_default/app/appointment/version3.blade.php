{{-- Appointment Version 3: Single-column centered layout with form on top, contact info row below --}}
<section class="bg-background py-20 md:py-28">
    <x-container id="appointment" class="px-4">
        {{-- Section header --}}
        <div class="mx-auto max-w-2xl text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-xs font-semibold uppercase tracking-wider text-primary">Get In Touch</span>
            </div>
            <h2 class="mt-4 text-3xl font-bold md:text-4xl lg:text-5xl">Contact Support Team</h2>
            <p class="mt-3 text-muted-foreground">
                Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
            </p>
        </div>

        {{-- Centered form card --}}
        <div class="mx-auto mt-12 max-w-xl">
            <div class="rounded-div border border-border bg-card p-6 shadow-lg md:p-8">
                <form action="/contact" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="v3-name" class="mb-1.5 flex items-center gap-1 text-sm font-medium text-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Full Name <span class="text-destructive">*</span>
                        </label>
                        <input
                            id="v3-name"
                            type="text"
                            name="name"
                            placeholder="Enter your full name"
                            required
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        />
                        @error('name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="v3-phone" class="mb-1.5 flex items-center gap-1 text-sm font-medium text-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Phone <span class="text-destructive">*</span>
                            </label>
                            <input
                                id="v3-phone"
                                type="tel"
                                name="phone"
                                placeholder="Your phone number"
                                required
                                class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                            />
                            @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="v3-email" class="mb-1.5 flex items-center gap-1 text-sm font-medium text-foreground">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Email
                            </label>
                            <input
                                id="v3-email"
                                type="email"
                                name="email"
                                placeholder="your@email.com"
                                class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                            />
                            @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="v3-subject" class="mb-1.5 flex items-center gap-1 text-sm font-medium text-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Service
                        </label>
                        <select
                            id="v3-subject"
                            name="subject"
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                            <option value="">Select Service</option>
                            @foreach ($appointmentServices ?? [] as $appointmentService)
                                <option value="{{ $appointmentService }}">{{ $appointmentService }}</option>
                            @endforeach
                        </select>
                        @error('subject') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="v3-message" class="mb-1.5 flex items-center gap-1 text-sm font-medium text-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-muted-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            Message
                        </label>
                        <textarea
                            id="v3-message"
                            name="message"
                            rows="3"
                            placeholder="Tell us about your concern or any preferences..."
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 resize-y"
                        ></textarea>
                        @error('message') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <x-form.element.input1 type="recaptcha" name="g-recaptcha-response" label="" div="1" />

                    <button
                        type="submit"
                        class="cursor-pointer w-full inline-flex items-center justify-center gap-2 rounded-button bg-primary px-6 py-3.5 text-sm font-semibold text-primary-foreground shadow-md transition hover:bg-primary/90 hover:shadow-lg"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Request Appointment
                    </button>
                </form>
            </div>
        </div>

        {{-- Contact info row below the form --}}
        <div class="mx-auto mt-12 grid max-w-4xl gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Address --}}
            @if(config('app.address'))
                <div class="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold">Office Address</h4>
                    <p class="mt-1 text-xs text-muted-foreground leading-relaxed">{{ config('app.address') }}</p>
                </div>
            @endif

            {{-- Phone --}}
            @if(config('app.phone'))
                <div class="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold">Call Us</h4>
                    <a href="tel:{{ config('app.phone') }}" class="cursor-pointer mt-1 text-xs font-medium text-primary hover:underline">{{ config('app.phone') }}</a>
                    @if(config('app.whatsapp'))
                        <a href="https://wa.me/{{ config('app.whatsapp') }}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment" target="_blank" rel="noopener noreferrer" class="cursor-pointer mt-1 inline-flex items-center gap-1 text-xs font-medium text-green-700 hover:underline dark:text-green-400">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                        </a>
                    @endif
                </div>
            @endif

            {{-- Working Hours --}}
            @if(config('app.working_hour'))
                <div class="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold">Working Hours</h4>
                    <p class="mt-1 text-xs text-muted-foreground leading-relaxed">{{ config('app.working_hour') }}</p>
                </div>
            @endif

            {{-- Email --}}
            @if(config('app.email'))
                <div class="flex flex-col items-center rounded-div border border-border bg-card p-5 text-center transition hover:shadow-md">
                    <div class="mb-3 inline-flex h-11 w-11 items-center justify-center rounded-full bg-primary/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-semibold">Email Us</h4>
                    <x-ui.email-image-link color="174491" :font-size="12" class="mt-1 text-xs font-medium text-primary hover:underline" />
                </div>
            @endif
        </div>
    </x-container>
</section>
