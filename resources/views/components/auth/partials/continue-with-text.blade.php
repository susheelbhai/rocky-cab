@props([
    'text' => 'Or continue with',
])

<div class="relative my-4">
    <div class="absolute inset-0 flex items-center">
        <span class="w-full border-t border-border"></span>
    </div>
    <div class="relative flex justify-center text-xs uppercase">
        <span class="bg-background px-2 text-muted-foreground">{{ $text }}</span>
    </div>
</div>
