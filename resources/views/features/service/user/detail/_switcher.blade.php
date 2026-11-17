{{-- Service detail compositor — includes sections based on versionSwitcher config --}}
@php $features = $data->features ?? []; @endphp
<div class="bg-background text-foreground">
    @relativeInclude('hero.index')
    @relativeInclude('layout.index')
</div>
