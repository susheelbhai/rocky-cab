@props([
    'title' => 'Are you sure?',
    'text' => '',
    'confirmButtonText' => 'Yes, proceed',
    'cancelButtonText' => 'Cancel',
    'method' => 'post',
    'href' => '',
    'style' => 'primary',
    'data' => [],
])

@php
    $buttonStyles = [
        'primary' => 'bg-primary text-primary-foreground hover:bg-primary/90',
        'success' => 'bg-success text-success-foreground hover:bg-success/90',
        'destructive' => 'bg-destructive text-destructive-foreground hover:bg-destructive/90',
        'warning' => 'bg-warning text-warning-foreground hover:bg-warning/90',
        'secondary' => 'bg-secondary text-secondary-foreground hover:bg-secondary/90',
    ];
    $buttonClass = $buttonStyles[$style] ?? $buttonStyles['primary'];
@endphp

<div x-data="{ processing: false }">
    <button
        type="button"
        class="cursor-pointer rounded-button px-4 py-2 text-sm font-medium {{ $buttonClass }} disabled:cursor-not-allowed disabled:opacity-60"
        :disabled="processing"
        @click="
            Swal.fire({
                title: '{{ $title }}',
                text: '{{ $text }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '{{ $confirmButtonText }}',
                cancelButtonText: '{{ $cancelButtonText }}',
                customClass: {
                    confirmButton: 'rounded-button',
                    cancelButton: 'rounded-button',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    processing = true;
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ $href }}';
                    form.style.display = 'none';

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = '{{ csrf_token() }}';
                    form.appendChild(csrf);

                    @if(strtolower($method) !== 'post')
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = '{{ strtoupper($method) }}';
                        form.appendChild(methodInput);
                    @endif

                    @foreach($data as $key => $value)
                        const input_{{ $loop->index }} = document.createElement('input');
                        input_{{ $loop->index }}.type = 'hidden';
                        input_{{ $loop->index }}.name = '{{ $key }}';
                        input_{{ $loop->index }}.value = '{{ $value }}';
                        form.appendChild(input_{{ $loop->index }});
                    @endforeach

                    document.body.appendChild(form);
                    form.submit();
                }
            })
        "
    >
        {{ $slot }}
    </button>
</div>
