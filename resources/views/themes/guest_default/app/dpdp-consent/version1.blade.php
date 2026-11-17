{{-- version1 — Bottom sticky bar with optional manage drawer --}}
<div
    x-data="dpdpConsentBanner(@js($dpdpConsent))"
    x-show="visible"
    x-cloak
    class="fixed inset-x-0 bottom-0 z-[80] border-t border-border bg-card p-4 shadow-lg md:p-6"
>
    <div class="mx-auto flex max-w-6xl flex-col gap-4">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div class="max-w-3xl">
                <h2 class="text-lg font-semibold text-foreground">{{ $dpdpConsent['title'] }}</h2>
                <p class="mt-2 text-sm text-muted-foreground">{{ $dpdpConsent['description'] }}</p>
                @if (! empty($dpdpConsent['data_fiduciary_name']))
                    <p class="mt-2 text-xs text-muted-foreground">
                        Data Fiduciary: {{ $dpdpConsent['data_fiduciary_name'] }}
                        @if (! empty($dpdpConsent['grievance_email']))
                            · {{ $dpdpConsent['grievance_email'] }}
                        @endif
                    </p>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="managing = !managing" class="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">
                    {{ $dpdpConsent['manage_label'] }}
                </button>
                <button type="button" @click="rejectOptional()" :disabled="saving" class="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">
                    {{ $dpdpConsent['reject_label'] }}
                </button>
                <button type="button" @click="acceptAll()" :disabled="saving" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    {{ $dpdpConsent['accept_label'] }}
                </button>
            </div>
        </div>

        <div x-show="managing" x-cloak class="border-t border-border pt-4">
            @relativeInclude('_purposes')
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ $dpdpConsent['privacy_url'] }}" class="cursor-pointer text-sm text-primary hover:underline">Privacy Policy</a>
                <button type="button" @click="save()" :disabled="saving" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                    {{ $dpdpConsent['save_label'] }}
                </button>
            </div>
        </div>
    </div>
</div>
