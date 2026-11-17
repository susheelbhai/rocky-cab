<x-layout.admin.app>
    <x-slot name="head">
        <title>Gallery - {{ $data['title'] }} | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <div class="overflow-hidden rounded-div bg-card shadow-md">
            {{-- Header --}}
            <div class="flex items-center justify-between border-b border-border p-6">
                <div>
                    <h1 class="mb-1 text-3xl font-bold text-foreground">{{ $data['title'] }}</h1>
                    <span class="text-muted-foreground">{{ $data['description'] ?? '' }}</span>
                    <span class="mt-1 block text-sm text-muted-foreground">{{ $data['created_date_time'] ?? '' }}</span>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.gallery.edit', $data['id']) }}"
                        class="inline-flex cursor-pointer items-center gap-1 rounded-button bg-warning px-3 py-2 text-sm font-medium text-warning-foreground hover:bg-warning/90">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                        Edit
                    </a>
                    <form action="{{ route('admin.gallery.destroy', $data['id']) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            @click="if(!confirm('Delete this gallery item? This action cannot be undone.')) $event.preventDefault()"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-button bg-destructive px-3 py-2 text-sm font-medium text-destructive-foreground hover:bg-destructive/90">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            {{-- Images Section --}}
            <div class="p-6">
                @php
                    $media = $data['media'] ?? [];
                    $mediaItems = is_object($media) ? $media->toArray() : (is_array($media) ? $media : []);
                @endphp

                <h2 class="mb-4 text-xl font-semibold text-foreground">
                    Images ({{ count($mediaItems) }})
                </h2>

                @if (count($mediaItems) > 0)
                    <div class="space-y-8">
                        @foreach ($mediaItems as $mediaItem)
                            @php
                                $item = is_array($mediaItem) ? $mediaItem : (method_exists($mediaItem, 'toArray') ? $mediaItem->toArray() : []);
                                $originalUrl = $item['original_url'] ?? '';
                                $name = $item['name'] ?? $item['file_name'] ?? '';
                                $size = $item['size'] ?? 0;
                                $mimeType = $item['mime_type'] ?? '';
                                $conversions = $item['generated_conversions'] ?? [];

                                // Build conversion URLs
                                $urls = ['Original' => $originalUrl];
                                if (!empty($conversions) && is_array($conversions)) {
                                    foreach (array_keys($conversions) as $conversion) {
                                        $urlParts = explode('/', $originalUrl);
                                        $fileName = array_pop($urlParts);
                                        $dotPos = strrpos($fileName, '.');
                                        $fileNameWithoutExt = substr($fileName, 0, $dotPos);
                                        $ext = substr($fileName, $dotPos);
                                        $urlParts[] = 'conversions';
                                        $urlParts[] = $fileNameWithoutExt . '-' . $conversion . $ext;
                                        $urls[ucfirst($conversion)] = implode('/', $urlParts);
                                    }
                                }
                            @endphp

                            <div class="rounded-div border border-border p-4">
                                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                    {{-- Image Preview --}}
                                    <div>
                                        <div class="aspect-square overflow-hidden rounded-div bg-muted">
                                            <img src="{{ $originalUrl }}" alt="{{ $name }}" class="h-full w-full object-cover">
                                        </div>
                                        <div class="mt-3">
                                            <p class="text-sm font-semibold text-foreground">{{ $name }}</p>
                                            <p class="text-xs text-muted-foreground">
                                                {{ number_format($size / 1024, 2) }} KB &bull; {{ $mimeType }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- URLs List --}}
                                    <div>
                                        <h3 class="mb-3 text-sm font-semibold text-foreground">Image URLs</h3>
                                        <div class="space-y-2">
                                            @foreach ($urls as $label => $url)
                                                <div class="rounded-div bg-muted/50 p-3">
                                                    <div class="mb-1 flex items-center justify-between">
                                                        <span class="text-xs font-medium text-muted-foreground">{{ $label }}</span>
                                                        <button type="button"
                                                            x-data="{ copied: false }"
                                                            @click="navigator.clipboard.writeText('{{ $url }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                            class="cursor-pointer text-primary transition-colors hover:text-primary/80">
                                                            <template x-if="!copied">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                                            </template>
                                                            <template x-if="copied">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                                            </template>
                                                        </button>
                                                    </div>
                                                    <input type="text" value="{{ $url }}" readonly
                                                        class="w-full rounded-div border border-border bg-card px-2 py-1 font-mono text-xs text-muted-foreground">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-12 text-center text-muted-foreground">
                        No images found
                    </div>
                @endif
            </div>
        </div>
    </x-admin.page>
</x-layout.admin.app>
