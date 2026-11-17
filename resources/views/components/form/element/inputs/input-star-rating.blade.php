{{-- input-star-rating.tsx: h-7 stars, fill-yellow-400, hover:scale-110 --}}
<div class="mb-4 space-y-1">
    <label for="{{ $name }}" class="{{ $labelClass }}">
        {{ $label }}{!! $requiredMark !!}
    </label>
    @include($__formTheme . '.inputs.partials.help-tooltip')
    <div
        x-data="{
            rating: {{ (int) old($name, $value ?? 0) }},
            hoverRating: 0,
            maxStars: {{ $maxStars ?? 5 }},
            setRating(star) {
                this.rating = star;
            }
        }"
        class="flex gap-1"
    >
        <input type="hidden" name="{{ $name }}" :value="rating">
        <template x-for="star in maxStars" :key="star">
            <button
                type="button"
                @click="setRating(star)"
                @mouseenter="hoverRating = star"
                @mouseleave="hoverRating = 0"
                class="cursor-pointer transition-transform hover:scale-110 focus:outline-none"
                :class="(hoverRating >= star || (!hoverRating && rating >= star)) ? 'text-yellow-400' : 'text-muted-foreground/50 hover:text-yellow-200'"
            >
                <svg class="h-7 w-7" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </button>
        </template>
    </div>
    @include($__formTheme . '.inputs.partials.field-error')
</div>
