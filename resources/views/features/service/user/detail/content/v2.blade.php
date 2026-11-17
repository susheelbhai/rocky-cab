{{-- Service Detail Content v2 — Card-wrapped sections --}}
<div class="space-y-6">
    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <p class="text-lg leading-relaxed text-muted-foreground md:text-xl">{{ $data['short_description'] }}</p>
    </div>

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <h2 class="mb-4 text-xl font-bold">Overview</h2>
        <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
            {!! $data['long_description1'] !!}
        </div>
    </div>

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <h2 class="mb-4 text-xl font-bold">How It Works</h2>
        <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
            {!! $data['long_description2'] !!}
        </div>
    </div>

    <div class="rounded-div bg-card p-6 ring-1 ring-border md:p-8">
        <h2 class="mb-4 text-xl font-bold">Why Choose Us</h2>
        <div class="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed">
            {!! $data['long_description3'] !!}
        </div>
    </div>
</div>
