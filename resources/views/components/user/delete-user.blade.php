@props([
    'action' => route('profile.destroy'),
])

<div class="space-y-6">
    <div class="rounded-div border border-border bg-card p-6">
        <h3 class="text-lg font-medium text-foreground">Delete Account</h3>
        <p class="mt-1 text-sm text-muted-foreground">Delete your account and all of its resources.</p>

        <div class="mt-4 space-y-4 rounded-div border border-destructive/20 bg-destructive/5 p-4">
            <div class="space-y-0.5 text-destructive">
                <p class="font-medium">Warning</p>
                <p class="text-sm">Please proceed with caution, this cannot be undone.</p>
            </div>

            <div x-data="{ showConfirm: false, password: '' }">
                <button
                    @click="showConfirm = true"
                    type="button"
                    class="cursor-pointer rounded-button bg-destructive px-4 py-2 text-sm font-medium text-destructive-foreground hover:bg-destructive/90"
                >
                    Delete account
                </button>

                {{-- Confirmation Modal --}}
                <div
                    x-show="showConfirm"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-50 flex items-center justify-center"
                >
                    {{-- Backdrop --}}
                    <div class="fixed inset-0 bg-black/50" @click="showConfirm = false"></div>

                    {{-- Dialog --}}
                    <div
                        class="relative z-10 w-full max-w-md rounded-div border border-border bg-card p-6 shadow-lg"
                        @keydown.escape.window="showConfirm = false"
                    >
                        <h4 class="text-lg font-semibold text-foreground">
                            Are you sure you want to delete your account?
                        </h4>
                        <p class="mt-2 text-sm text-muted-foreground">
                            Once your account is deleted, all of its resources and data will also be permanently deleted.
                            Please enter your password to confirm you would like to permanently delete your account.
                        </p>

                        <form method="POST" action="{{ $action }}" class="mt-4 space-y-4">
                            @csrf
                            @method('DELETE')

                            <div>
                                <label for="delete-password" class="sr-only">Password</label>
                                <input
                                    id="delete-password"
                                    type="password"
                                    name="password"
                                    x-model="password"
                                    placeholder="Password"
                                    autocomplete="current-password"
                                    class="w-full rounded-button border border-border bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary"
                                />
                                @error('password')
                                    <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    @click="showConfirm = false; password = ''"
                                    class="cursor-pointer rounded-button bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground hover:bg-secondary/80"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    class="cursor-pointer rounded-button bg-destructive px-4 py-2 text-sm font-medium text-destructive-foreground hover:bg-destructive/90"
                                >
                                    Delete account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
