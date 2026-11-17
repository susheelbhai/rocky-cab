{{-- Fleet index compositor — includes sections based on versionSwitcher config --}}
<div class="min-h-screen bg-background text-foreground">
    @if (! empty($sections['hero']))
        @relativeInclude('hero.index')
    @endif
    @if (! empty($sections['layout']))
        @relativeInclude('layout.index')
    @endif
</div>
