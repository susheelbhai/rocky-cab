@props(['reorderUrl'])

<div
    x-data="{ hasChanges: false, saving: false }"
    x-init="
        $nextTick(() => {
            const tbody = $el.querySelector('[data-sortable-body]');
            if (!tbody || !window.Sortable) return;
            window.Sortable.create(tbody, {
                handle: '[data-sort-handle]',
                animation: 150,
                ghostClass: 'opacity-50',
                onEnd: () => { hasChanges = true; },
            });
        })
    "
>
    <div x-show="hasChanges" x-cloak class="mb-4 flex items-center gap-3">
        <button
            type="button"
            x-on:click.prevent="
                const tbody = $el.closest('[x-data]').querySelector('[data-sortable-body]');
                if (!tbody) return;
                const ids = [...tbody.querySelectorAll('tr[data-id]')].map(row => Number(row.dataset.id));
                const csrfToken = document.querySelector('meta[name=csrf-token]')?.content;
                saving = true;
                fetch('{{ $reorderUrl }}', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ ids }),
                })
                .then(r => { if (r.ok) { hasChanges = false; } else { alert('Error: ' + r.status); } })
                .catch(e => alert(e.message))
                .finally(() => { saving = false; });
            "
            x-bind:disabled="saving"
            class="inline-flex cursor-pointer items-center gap-2 rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            <span x-text="saving ? 'Saving...' : 'Save Order'"></span>
        </button>
        <span class="text-sm text-muted-foreground">You have unsaved order changes</span>
    </div>

    {{ $slot }}
</div>
