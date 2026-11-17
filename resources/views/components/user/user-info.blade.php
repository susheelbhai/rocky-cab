@props([
    'user' => null,
])

@php
    $name = $user->name ?? '';
    $email = $user->email ?? '';
    $avatar = $user->profile_pic ?? $user->display_img ?? $user->avatar ?? null;
    $initials = collect(explode(' ', $name))
        ->filter()
        ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
        ->take(2)
        ->implode('');
@endphp

<div class="flex items-center gap-2">
    {{-- Avatar --}}
    @if($avatar)
        <img
            src="{{ $avatar }}"
            alt="{{ $name }}"
            class="h-8 w-8 rounded-full object-cover"
        />
    @else
        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-medium text-primary-foreground">
            {{ $initials }}
        </div>
    @endif

    {{-- Name and Email --}}
    <div class="grid flex-1 text-left leading-tight">
        <span class="truncate text-sm font-medium text-foreground">{{ $name }}</span>
        <span class="truncate text-xs text-muted-foreground">{{ $email }}</span>
    </div>
</div>
