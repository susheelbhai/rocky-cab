<x-layout.user.app>
    <x-slot name="head">
        <title>{{ $data['title'] }} | {{ config('app.name') }}</title>
    </x-slot>
    <div class="min-h-screen bg-background text-foreground">
        @if (! empty($sections['layout']))
            @relativeInclude('detail.layout.index')
        @endif
        @if (! empty($sections['fares']))
            @relativeInclude('detail.fares.index')
        @endif
        @if (! empty($sections['booking']))
            @relativeInclude('detail.booking.index')
        @endif
    </div>
</x-layout.user.app>
