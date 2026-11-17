<x-layout.user.app>
    <x-slot name="head">
        <title>Cab Routes | {{ config('app.name') }}</title>
    </x-slot>
    <div class="min-h-screen bg-background text-foreground">
        @if (! empty($sections['hero']))
            @relativeInclude('index.hero.index')
        @endif
        @if (! empty($sections['layout']))
            @relativeInclude('index.layout.index')
        @endif
    </div>
</x-layout.user.app>
