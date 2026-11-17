{{-- Fleet detail compositor — includes sections based on versionSwitcher config --}}
<div class="bg-background text-foreground">
    @if (! empty($sections['layout']))
        @relativeInclude('layout.index')
    @endif
</div>
