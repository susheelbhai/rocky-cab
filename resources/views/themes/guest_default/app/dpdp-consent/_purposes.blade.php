<ul class="space-y-3">
    <template x-for="purpose in consent.purposes" :key="purpose.key">
        <li class="rounded-div border border-border bg-card p-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-foreground" x-text="purpose.title"></div>
                    <p class="mt-1 text-sm text-muted-foreground" x-text="purpose.description"></p>
                </div>
                <button
                    type="button"
                    role="switch"
                    :aria-checked="selected[purpose.key] ? 'true' : 'false'"
                    :disabled="purpose.required"
                    @click="toggle(purpose.key, purpose.required)"
                    :class="(selected[purpose.key] ? 'bg-primary' : 'bg-input-border') + (purpose.required ? ' cursor-not-allowed opacity-60' : ' cursor-pointer')"
                    class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition"
                >
                    <span
                        class="inline-block h-5 w-5 transform rounded-full bg-primary-foreground transition"
                        :class="selected[purpose.key] ? 'translate-x-5' : 'translate-x-0.5'"
                    ></span>
                </button>
            </div>
        </li>
    </template>
</ul>
