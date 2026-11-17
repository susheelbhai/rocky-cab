{{--
    Pending email/phone change confirmation (Blade parity for ContactChangeConfirm.tsx).

    Expects:
      $pendingContactChanges  array<string,string>  field => new value (email/phone)
      $confirmRoute           string                named route to PATCH the code to
      $cancelRoute            string|null           named route to discard a pending change (optional)
      $resendRoute            string|null           named route to re-send the OTP (optional)
--}}
@php($pendingContactChanges = $pendingContactChanges ?? [])
@php($cancelRoute = $cancelRoute ?? null)
@php($resendRoute = $resendRoute ?? null)
@php($codeLength = (int) config('otp.length', 6))

@if (! empty($pendingContactChanges))
    <div class="mt-6 space-y-4 rounded-div border border-warning/40 bg-warning/10 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-warning/20">
                <svg class="h-5 w-5 text-warning" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-foreground">Confirm your new contact details</p>
                <p class="mt-1 text-sm text-muted-foreground">
                    For your security, changes to your email or phone are not applied until you enter the
                    code we sent to the new value.
                </p>
            </div>
        </div>

        @foreach ($pendingContactChanges as $field => $newValue)
            @php($label = $field === 'email' ? 'email address' : 'phone number')
            @php($formId = 'contact-otp-confirm-'.$field)
            @php($oldCode = old('field') === $field ? (string) old('code', '') : '')
            @php($oldDigits = array_pad($oldCode === '' ? [] : str_split($oldCode), $codeLength, ''))

            <div
                class="rounded-div border border-border bg-card p-4"
                x-data="{
                    length: {{ $codeLength }},
                    digits: @js($oldDigits),
                    get otpValue() {
                        return this.digits.join('');
                    },
                    handleInput(index, event) {
                        const value = event.target.value.replace(/\D/g, '').slice(-1);
                        event.target.value = value;
                        this.digits[index] = value;
                        this.digits = [...this.digits];
                        if (value && index < this.length - 1) {
                            this.$refs['digit' + (index + 1)]?.focus();
                        }
                    },
                    handleKeydown(index, event) {
                        if (event.key === 'Backspace' && !this.digits[index] && index > 0) {
                            this.$refs['digit' + (index - 1)]?.focus();
                        }
                    },
                    handlePaste(event) {
                        event.preventDefault();
                        const paste = event.clipboardData.getData('text').replace(/\D/g, '').slice(0, this.length);
                        const next = [];
                        for (let i = 0; i < this.length; i++) {
                            next[i] = paste[i] || '';
                        }
                        this.digits = next;
                        const focusIndex = Math.min(Math.max(paste.length, 1), this.length) - 1;
                        this.$refs['digit' + focusIndex]?.focus();
                    },
                }"
            >
                <form id="{{ $formId }}" method="POST" action="{{ route($confirmRoute) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="field" value="{{ $field }}" />
                    <input type="hidden" name="code" :value="otpValue" />
                </form>

                <p class="text-sm text-muted-foreground">
                    Enter the code sent to your new {{ $label }}:
                    <span class="font-medium text-foreground">{{ $newValue }}</span>
                </p>

                <div class="mt-3 grid gap-2">
                    <label for="contact-otp-{{ $field }}-0" class="text-sm font-medium leading-none text-foreground">
                        Verification code
                    </label>
                    <div class="flex items-center" @paste="handlePaste($event)">
                        @for ($i = 0; $i < $codeLength; $i++)
                            <input
                                id="contact-otp-{{ $field }}-{{ $i }}"
                                type="text"
                                inputmode="numeric"
                                maxlength="1"
                                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                x-ref="digit{{ $i }}"
                                :value="digits[{{ $i }}]"
                                @input="handleInput({{ $i }}, $event)"
                                @keydown="handleKeydown({{ $i }}, $event)"
                                class="relative flex h-9 w-9 items-center justify-center border-y border-r border-input bg-background text-center text-sm shadow-sm outline-none transition-all first:rounded-l-md first:border-l last:rounded-r-md focus:z-10 focus:ring-1 focus:ring-ring"
                            />
                        @endfor
                    </div>
                    @if (old('field') === $field)
                        @error('code')
                            <span class="text-sm text-destructive">{{ $message }}</span>
                        @enderror
                        @error('field')
                            <span class="text-sm text-destructive">{{ $message }}</span>
                        @enderror
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button
                        type="submit"
                        form="{{ $formId }}"
                        :disabled="otpValue.length < length"
                        class="flex cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-sm text-primary-foreground disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Confirm {{ $label }}
                    </button>

                    @if ($resendRoute)
                        <form method="POST" action="{{ route($resendRoute) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="field" value="{{ $field }}" />
                            <button
                                type="submit"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-button border border-border bg-card px-4 py-2 text-sm text-foreground transition-colors hover:bg-muted"
                            >
                                Resend code
                            </button>
                        </form>
                    @endif

                    @if ($cancelRoute)
                        <form method="POST" action="{{ route($cancelRoute) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="field" value="{{ $field }}" />
                            <button
                                type="submit"
                                class="flex cursor-pointer items-center justify-center gap-2 rounded-button px-4 py-2 text-sm text-destructive transition-colors hover:underline"
                            >
                                Cancel / use a different {{ $label }}
                            </button>
                        </form>
                    @endif
                </div>

                @if (old('field') === $field)
                    @error('resend')
                        <span class="mt-2 block text-sm text-destructive">{{ $message }}</span>
                    @enderror
                @endif

                @if (session('status') === __('We sent a new code to your new :field.', ['field' => $label]))
                    <span class="mt-2 block text-sm font-medium text-success">
                        A new code was sent to {{ $newValue }}.
                    </span>
                @endif
            </div>
        @endforeach
    </div>
@endif
