{{-- Auto-detects session flash data and renders the appropriate flash-message component --}}

@if(session('success'))
    @include('components.ui.flash-message', ['type' => 'success', 'message' => session('success')])
@endif

@if(session('error'))
    @include('components.ui.flash-message', ['type' => 'error', 'message' => session('error')])
@endif

@if(session('warning'))
    @include('components.ui.flash-message', ['type' => 'warning', 'message' => session('warning')])
@endif

@if(session('info'))
    @include('components.ui.flash-message', ['type' => 'info', 'message' => session('info')])
@endif
