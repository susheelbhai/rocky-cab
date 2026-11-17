<x-layout.partner.app>

    <x-slot name="head">
        <title>Appearance settings - {{ config('app.name') }}</title>
    </x-slot>

    <div class="space-y-6">
        <div>
            <h3 class="text-lg font-medium text-foreground">Appearance settings</h3>
            <p class="text-sm text-muted-foreground">Update your account's appearance settings</p>
        </div>

        <div x-data="{
            appearance: '{{ $appearance ?? 'system' }}',
            setAppearance(value) {
                this.appearance = value;
                document.cookie = 'appearance=' + value + ';path=/;max-age=31536000;SameSite=Lax';

                if (value === 'dark' || (value === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        }">
            <div class="inline-flex gap-1 rounded-div bg-neutral-100 p-1 dark:bg-neutral-800">
                <button
                    type="button"
                    @click="setAppearance('light')"
                    :class="appearance === 'light'
                        ? 'bg-white shadow-xs dark:bg-neutral-700 dark:text-neutral-100'
                        : 'text-neutral-500 hover:bg-neutral-200/60 hover:text-black dark:text-neutral-400 dark:hover:bg-neutral-700/60'"
                    class="flex cursor-pointer items-center rounded-div px-3.5 py-1.5 transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <span class="ml-1.5 text-sm">Light</span>
                </button>

                <button
                    type="button"
                    @click="setAppearance('dark')"
                    :class="appearance === 'dark'
                        ? 'bg-white shadow-xs dark:bg-neutral-700 dark:text-neutral-100'
                        : 'text-neutral-500 hover:bg-neutral-200/60 hover:text-black dark:text-neutral-400 dark:hover:bg-neutral-700/60'"
                    class="flex cursor-pointer items-center rounded-div px-3.5 py-1.5 transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    <span class="ml-1.5 text-sm">Dark</span>
                </button>

                <button
                    type="button"
                    @click="setAppearance('system')"
                    :class="appearance === 'system'
                        ? 'bg-white shadow-xs dark:bg-neutral-700 dark:text-neutral-100'
                        : 'text-neutral-500 hover:bg-neutral-200/60 hover:text-black dark:text-neutral-400 dark:hover:bg-neutral-700/60'"
                    class="flex cursor-pointer items-center rounded-div px-3.5 py-1.5 transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 h-4 w-4" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>
                    <span class="ml-1.5 text-sm">System</span>
                </button>
            </div>
        </div>
    </div>

</x-layout.partner.app>
