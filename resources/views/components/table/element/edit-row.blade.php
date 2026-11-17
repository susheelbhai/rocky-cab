@props(['action' => '', 'method' => 'PUT', 'fields' => []])

<tr x-data="{ editing: false }" class="border-t border-border">
    <template x-if="!editing">
        <td colspan="{{ count($fields) + 1 }}" class="contents">
            @foreach($fields as $field)
                <td class="p-3 text-sm text-foreground">
                    {{ $field['value'] ?? '' }}
                </td>
            @endforeach
            <td class="p-3">
                <button @click="editing = true" type="button" class="cursor-pointer text-sm text-primary hover:text-primary/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path>
                        <path d="m15 5 4 4"></path>
                    </svg>
                </button>
            </td>
        </td>
    </template>
    <template x-if="editing">
        <td colspan="{{ count($fields) + 1 }}" class="contents">
            <form action="{{ $action }}" method="POST" class="contents">
                @csrf
                @method($method)
                @foreach($fields as $field)
                    <td class="p-3">
                        <input
                            type="{{ $field['type'] ?? 'text' }}"
                            name="{{ $field['name'] }}"
                            value="{{ $field['value'] ?? '' }}"
                            class="w-full rounded-div border border-border bg-input-bg px-2 py-1 text-sm text-input-text"
                            placeholder="{{ $field['placeholder'] ?? '' }}"
                        >
                    </td>
                @endforeach
                <td class="p-3 flex items-center gap-2">
                    <button type="submit" class="cursor-pointer rounded-button bg-primary px-3 py-1 text-xs text-primary-foreground hover:bg-primary/90">
                        Save
                    </button>
                    <button @click="editing = false" type="button" class="cursor-pointer text-xs text-muted-foreground hover:text-foreground">
                        Cancel
                    </button>
                </td>
            </form>
        </td>
    </template>
</tr>
