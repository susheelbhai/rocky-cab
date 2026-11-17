{{-- Shared month grid. Parent x-data must expose calendar helpers. --}}
<div class="w-[18.5rem] rounded-div border border-border bg-background p-2">
    <div class="mb-2 flex items-center justify-between gap-1">
        <button
            type="button"
            @click="prevMonth()"
            class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-button text-muted-foreground hover:bg-accent hover:text-foreground"
            aria-label="Previous month"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <div class="flex min-w-0 flex-1 items-center justify-center gap-1">
            <select
                x-model.number="viewMonth"
                @change="generateDays()"
                class="cursor-pointer border-none bg-transparent py-1 text-sm font-medium text-foreground outline-none"
                aria-label="Month"
            >
                <template x-for="(month, idx) in months" :key="idx">
                    <option :value="idx" x-text="month"></option>
                </template>
            </select>
            <select
                x-model.number="viewYear"
                @change="generateDays()"
                class="cursor-pointer border-none bg-transparent py-1 text-sm font-medium text-foreground outline-none"
                aria-label="Year"
            >
                <template x-for="year in years" :key="year">
                    <option :value="year" x-text="year"></option>
                </template>
            </select>
        </div>
        <button
            type="button"
            @click="nextMonth()"
            class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-button text-muted-foreground hover:bg-accent hover:text-foreground"
            aria-label="Next month"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
    </div>

    <div class="grid grid-cols-7 gap-1 text-center text-xs font-medium text-muted-foreground">
        <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
    </div>

    <div class="mt-1 grid grid-cols-7 gap-1">
        <template x-for="(cell, index) in days" :key="index">
            <button
                type="button"
                @click="selectDate(cell)"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-button text-sm transition"
                :class="dayClass(cell)"
                x-text="cell.day"
            ></button>
        </template>
    </div>
</div>
