<x-layout.user.app>
    <x-slot name="head">
        <title>About Us | {{ config('app.name') }}</title>
    </x-slot>

    <div class="bg-background text-foreground">
        @relativeInclude('hero.index')
        @relativeInclude('story.index')
        @relativeInclude('values.index')
        @relativeInclude('founder.index')
        @relativeInclude('cta.index')
    </div>
</x-layout.user.app>
