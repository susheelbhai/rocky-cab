@if($data->hasPages())
<div class="flex items-center justify-between border-t border-border bg-background px-4 py-3 sm:px-6">
    {{ $data->links() }}
</div>
@endif
