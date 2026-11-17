{{-- version3 — Full-page consent gate --}}
<div
    x-data="dpdpConsentBanner(@js($dpdpConsent))"
    x-show="visible"
    x-cloak
    class="fixed inset-0 z-[90] overflow-y-auto bg-background"
>
    <div class="mx-auto flex min-h-full max-w-2xl flex-col justify-center px-4 py-12">
        <p class="text-sm font-semibold tracking-wider text-primary uppercase">Consent required</p>
        <h1 class="mt-2 text-3xl font-bold text-foreground md:text-4xl">{{ $dpdpConsent['title'] }}</h1>
        <p class="mt-4 text-muted-foreground">{{ $dpdpConsent['description'] }}</p>
        @if (! empty($dpdpConsent['data_fiduciary_name']))
            <div class="mt-6 rounded-div border border-border bg-card p-4 text-sm text-muted-foreground">
                <div>Data Fiduciary: {{ $dpdpConsent['data_fiduciary_name'] }}</div>
                @if (! empty($dpdpConsent['grievance_email']))
                    <div class="mt-1">{{ $dpdpConsent['grievance_email'] }}</div>
                @endif
            </div>
        @endif

        <div class="mt-8">
            @relativeInclude('_purposes')
        </div>

        <div class="mt-8 flex flex-col gap-3">
            <button type="button" @click="acceptAll()" :disabled="saving" class="cursor-pointer rounded-button bg-primary px-4 py-3 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                {{ $dpdpConsent['accept_label'] }}
            </button>
            <button type="button" @click="save()" :disabled="saving" class="cursor-pointer rounded-button border border-border px-4 py-3 text-sm font-medium text-foreground hover:bg-muted">
                {{ $dpdpConsent['save_label'] }}
            </button>
            <button type="button" @click="rejectOptional()" :disabled="saving" class="cursor-pointer rounded-button px-4 py-3 text-sm font-medium text-muted-foreground hover:text-foreground">
                {{ $dpdpConsent['reject_label'] }}
            </button>
            <a href="{{ $dpdpConsent['privacy_url'] }}" class="cursor-pointer text-center text-sm text-primary hover:underline">Privacy Policy</a>
        </div>
    </div>
</div>
