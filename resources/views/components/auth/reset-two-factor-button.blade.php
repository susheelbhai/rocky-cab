@props([
    'userId' => null,
    'route' => '',
])

<div
    x-data="{
        processing: false,
        handleReset() {
            if (this.processing) return;

            Swal.fire({
                title: 'Reset Two-Factor Authentication?',
                text: 'This will disable 2FA for this user. They will need to set it up again.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, reset it',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.processing = true;
                    this.$refs.resetForm.submit();
                }
            });
        }
    }"
    class="inline-block"
>
    <form x-ref="resetForm" method="POST" action="{{ $route }}" class="hidden">
        @csrf
    </form>

    <button
        type="button"
        x-on:click="handleReset()"
        :disabled="processing"
        class="cursor-pointer rounded-button bg-destructive/80 px-3 py-1 text-sm font-medium text-destructive-foreground transition-colors hover:bg-destructive disabled:cursor-not-allowed disabled:opacity-60"
    >
        Reset 2FA
    </button>
</div>
