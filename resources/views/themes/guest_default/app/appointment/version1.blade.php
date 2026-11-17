<section class="bg-background pb-20 md:py-28">
    <x-container id="appointment" class="px-4">
        <div class="mb-12 text-center">
            <span class="text-sm font-semibold tracking-wider text-primary uppercase">Get In Touch</span>
            <h2 class="mt-2 text-3xl font-bold md:text-4xl lg:text-5xl">Contact Support Team</h2>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
            </p>
        </div>

        <div class="grid gap-8 md:grid-cols-2">
            {{-- Left: Contact info boxes stacked vertically --}}
            <div class="order-2 md:order-1 flex flex-col gap-4">
                {{-- Address --}}
                @if(config('app.address'))
                    <div class="rounded-div bg-card p-6 ring-1 ring-border">
                        <div class="flex items-start gap-4">
                            <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold">Office Address</h3>
                                <p class="mt-1 text-sm text-muted-foreground">{{ config('app.address') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Phone --}}
                @if(config('app.phone'))
                    <div class="rounded-div bg-card p-6 ring-1 ring-border">
                        <div class="flex items-start gap-4">
                            <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold">Call Us</h3>
                                <a href="tel:{{ config('app.phone') }}" class="cursor-pointer mt-1 inline-block text-sm font-medium text-primary hover:underline">
                                    {{ config('app.phone') }}
                                </a>
                                @if(config('app.whatsapp'))
                                    <div class="mt-1">
                                        <a href="https://wa.me/{{ config('app.whatsapp') }}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment" target="_blank" rel="noopener noreferrer" class="cursor-pointer inline-flex items-center gap-1.5 text-sm font-medium text-green-700 hover:underline dark:text-green-400">
                                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Working Hours --}}
                @if(config('app.working_hour'))
                    <div class="rounded-div bg-card p-6 ring-1 ring-border">
                        <div class="flex items-start gap-4">
                            <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold">Working Hours</h3>
                                <p class="mt-1 text-sm text-muted-foreground">{{ config('app.working_hour') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Email --}}
                @if(config('app.email'))
                    <div class="rounded-div bg-card p-6 ring-1 ring-border">
                        <div class="flex items-start gap-4">
                            <div class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-semibold">Email Us</h3>
                                <x-ui.email-image-link color="174491" :font-size="14" class="mt-1 inline-block text-sm font-medium text-primary hover:underline" />
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: Appointment form --}}
            <div class="order-1 md:order-2 rounded-div bg-card p-6 shadow-lg ring-1 ring-border md:p-8">
                <div class="mb-6 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="text-lg font-bold">Contact Support Team</h3>
                </div>

                <form action="/contact" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <input
                            type="text"
                            name="name"
                            placeholder="Your Full Name *"
                            required
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                        @error('name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <input
                            type="tel"
                            name="phone"
                            placeholder="Phone Number *"
                            required
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                        @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <input
                            type="email"
                            name="email"
                            placeholder="Email (optional)"
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                        @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <select
                            name="subject"
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                        >
                            <option value="">Select Service</option>
                            @foreach ($appointmentServices ?? [] as $appointmentService)
                                <option value="{{ $appointmentService }}">{{ $appointmentService }}</option>
                            @endforeach
                        </select>
                        @error('subject') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <textarea
                            name="message"
                            rows="3"
                            placeholder="Any message (optional)"
                            class="w-full rounded-div border border-border bg-input-bg px-4 py-3 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary resize-y"
                        ></textarea>
                        @error('message') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                    </div>

                    <x-form.element.input1 type="recaptcha" name="g-recaptcha-response" label="" div="1" />

                    <button
                        type="submit"
                        class="cursor-pointer w-full inline-flex items-center justify-center gap-2 rounded-button bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow transition hover:bg-primary/90"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Request Appointment
                    </button>
                </form>
            </div>
        </div>
    </x-container>
</section>
