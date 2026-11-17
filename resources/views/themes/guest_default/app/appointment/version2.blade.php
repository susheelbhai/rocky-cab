{{-- Appointment Version 2: Split-screen design with primary-colored left panel --}}
<section class="bg-background py-20 md:py-28">
    <x-container id="appointment" class="px-4">
        <div class="overflow-hidden rounded-div ring-1 ring-border shadow-xl">
            <div class="grid md:grid-cols-5">
                {{-- Left panel — colored background with contact details --}}
                <div class="relative bg-primary p-8 md:col-span-2 md:p-10">
                    {{-- Decorative circles --}}
                    <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
                    <div class="pointer-events-none absolute -bottom-10 -left-10 h-36 w-36 rounded-full bg-white/5"></div>

                    <h2 class="relative text-2xl font-bold text-primary-foreground md:text-3xl">Contact Support Team</h2>
                    <p class="relative mt-3 text-sm text-primary-foreground/80">
                        Need a cab, an outstation trip, or help with a booking? Our support team is available 24x7 to assist you.
                    </p>

                    <div class="relative mt-10 space-y-6">
                        {{-- Address --}}
                        @if(config('app.address'))
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-primary-foreground">Office Address</h4>
                                    <p class="mt-0.5 text-xs text-primary-foreground/70">{{ config('app.address') }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Phone --}}
                        @if(config('app.phone'))
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-primary-foreground">Call Us</h4>
                                    <a href="tel:{{ config('app.phone') }}" class="cursor-pointer mt-0.5 inline-block text-xs font-medium text-primary-foreground/90 hover:text-primary-foreground">
                                        {{ config('app.phone') }}
                                    </a>
                                    @if(config('app.whatsapp'))
                                        <div class="mt-1">
                                            <a href="https://wa.me/{{ config('app.whatsapp') }}?text=Hi%2C%20I%27d%20like%20to%20book%20an%20appointment" target="_blank" rel="noopener noreferrer" class="cursor-pointer inline-flex items-center gap-1 text-xs font-medium text-green-200 hover:text-green-100">
                                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Working Hours --}}
                        @if(config('app.working_hour'))
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-primary-foreground">Working Hours</h4>
                                    <p class="mt-0.5 text-xs text-primary-foreground/70">{{ config('app.working_hour') }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Email --}}
                        @if(config('app.email'))
                            <div class="flex items-start gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary-foreground" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-semibold text-primary-foreground">Email Us</h4>
                                    <x-ui.email-image-link color="ffffff" :font-size="12" class="mt-0.5 inline-block text-xs font-medium text-primary-foreground/90 hover:text-primary-foreground" />
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right panel — form on white/card background --}}
                <div class="bg-card p-8 md:col-span-3 md:p-10">
                    <div class="mb-1">
                        <span class="text-xs font-semibold uppercase tracking-wider text-primary">Get In Touch</span>
                    </div>
                    <h3 class="text-xl font-bold">Schedule Your Visit</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Fill out the form below and we'll get back to you shortly.</p>

                    <form action="/contact" method="POST" class="mt-6 space-y-4">
                        @csrf

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="v2-name" class="mb-1 block text-xs font-medium text-foreground">Full Name <span class="text-destructive">*</span></label>
                                <input
                                    id="v2-name"
                                    type="text"
                                    name="name"
                                    required
                                    class="w-full rounded-div border border-border bg-input-bg px-4 py-2.5 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                />
                                @error('name') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="v2-phone" class="mb-1 block text-xs font-medium text-foreground">Phone <span class="text-destructive">*</span></label>
                                <input
                                    id="v2-phone"
                                    type="tel"
                                    name="phone"
                                    required
                                    class="w-full rounded-div border border-border bg-input-bg px-4 py-2.5 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                />
                                @error('phone') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="v2-email" class="mb-1 block text-xs font-medium text-foreground">Email</label>
                                <input
                                    id="v2-email"
                                    type="email"
                                    name="email"
                                    class="w-full rounded-div border border-border bg-input-bg px-4 py-2.5 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                />
                                @error('email') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="v2-subject" class="mb-1 block text-xs font-medium text-foreground">Service</label>
                                <select
                                    id="v2-subject"
                                    name="subject"
                                    class="w-full rounded-div border border-border bg-input-bg px-4 py-2.5 text-sm text-input-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"
                                >
                                    <option value="">Select Service</option>
                                    @foreach ($appointmentServices ?? [] as $appointmentService)
                                        <option value="{{ $appointmentService }}">{{ $appointmentService }}</option>
                                    @endforeach
                                </select>
                                @error('subject') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="v2-message" class="mb-1 block text-xs font-medium text-foreground">Message</label>
                            <textarea
                                id="v2-message"
                                name="message"
                                rows="3"
                                placeholder="Any additional notes..."
                                class="w-full rounded-div border border-border bg-input-bg px-4 py-2.5 text-sm text-input-text placeholder:text-muted-foreground focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary resize-y"
                            ></textarea>
                            @error('message') <p class="mt-1 text-xs text-destructive">{{ $message }}</p> @enderror
                        </div>

                        <x-form.element.input1 type="recaptcha" name="g-recaptcha-response" label="" div="1" />

                        <button
                            type="submit"
                            class="cursor-pointer inline-flex items-center justify-center gap-2 rounded-button bg-primary px-8 py-3 text-sm font-semibold text-primary-foreground shadow transition hover:bg-primary/90"
                        >
                            Request Appointment
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </x-container>
</section>
