{{-- version2 — Centered modal with purpose toggles --}}
<div
    x-data="dpdpConsentBanner(@js($dpdpConsent))"
    x-show="visible"
    x-cloak
    class="fixed inset-0 z-[80] flex items-center justify-center bg-background/80 p-4"
>
    <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-div border border-border bg-card p-6 shadow-lg md:p-8">
        <h2 class="text-2xl font-semibold text-foreground">{{ $dpdpConsent['title'] }}</h2>
        <p class="mt-3 text-sm text-muted-foreground">{{ $dpdpConsent['description'] }}</p>
        @if (! empty($dpdpConsent['data_fiduciary_name']))
            <p class="mt-2 text-xs text-muted-foreground">
                Data Fiduciary: {{ $dpdpConsent['data_fiduciary_name'] }}
                @if (! empty($dpdpConsent['grievance_email']))
                    · {{ $dpdpConsent['grievance_email'] }}
                @endif
            </p>
        @endif

        <div class="mt-6">
            @relativeInclude('_purposes')
        </div>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
            <a href="{{ $dpdpConsent['privacy_url'] }}" class="cursor-pointer self-center text-sm text-primary hover:underline sm:mr-auto">Privacy Policy</a>
            <button type="button" @click="rejectOptional()" :disabled="saving" class="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">
                {{ $dpdpConsent['reject_label'] }}
            </button>
            <button type="button" @click="save()" :disabled="saving" class="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted">
                {{ $dpdpConsent['save_label'] }}
            </button>
            <button type="button" @click="acceptAll()" :disabled="saving" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                {{ $dpdpConsent['accept_label'] }}
            </button>
        </div>
    </div>
</div>
