<x-layout.admin.app>
    <x-slot name="head">
        <title>Gallery | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        {{-- Add New Button --}}
        <div class="mb-6">
            <a href="{{ route('admin.gallery.create') }}"
                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                Add New
            </a>
        </div>

        @if (count($data) > 0)
            {{-- Card Grid --}}
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($data as $i)
                    <div class="flex flex-col overflow-hidden rounded-div border border-border bg-card shadow-sm transition-shadow hover:shadow-md">
                        {{-- Image Preview Area --}}
                        <div class="relative h-48 bg-muted">
                            @php
                                $images = $i['images'] ?? [];
                                $media = $i['media'] ?? [];
                                // Determine image count from media objects or image URL strings
                                if (!empty($media)) {
                                    $allImages = is_array($media) ? $media : (method_exists($media, 'toArray') ? $media->toArray() : []);
                                    $imageCount = count($allImages);
                                    $previewImages = [];
                                    foreach (array_slice($allImages, 0, 4) as $m) {
                                        $previewImages[] = is_array($m) ? ($m['original_url'] ?? '') : (is_object($m) ? ($m->original_url ?? '') : '');
                                    }
                                } elseif (!empty($images)) {
                                    $allImages = is_array($images) ? $images : (method_exists($images, 'toArray') ? $images->toArray() : []);
                                    $imageCount = count($allImages);
                                    $previewImages = array_slice($allImages, 0, 4);
                                } else {
                                    $imageCount = 0;
                                    $previewImages = [];
                                }
                            @endphp

                            @if (count($previewImages) > 0)
                                <div class="grid h-full grid-cols-2 gap-1 p-1">
                                    @foreach ($previewImages as $index => $imgUrl)
                                        <div class="relative overflow-hidden bg-muted {{ count($previewImages) === 1 ? 'col-span-2' : '' }} {{ count($previewImages) === 3 && $index === 0 ? 'col-span-2' : '' }}">
                                            <img src="{{ $imgUrl }}" alt="" class="h-full w-full object-cover" />
                                            {{-- +N overlay on 4th image --}}
                                            @if ($index === 3 && $imageCount > 4)
                                                <div class="absolute inset-0 flex items-center justify-center bg-black/60">
                                                    <span class="text-2xl font-bold text-white">+{{ $imageCount - 4 }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Image count badge --}}
                                <div class="absolute top-2 right-2 rounded bg-black/70 px-2 py-1 text-xs font-semibold text-white">
                                    {{ $imageCount }} {{ $imageCount === 1 ? 'image' : 'images' }}
                                </div>
                            @else
                                <div class="flex h-full w-full items-center justify-center text-muted-foreground">
                                    No Images
                                </div>
                            @endif
                        </div>

                        {{-- Card Body --}}
                        <div class="flex flex-1 flex-col p-4">
                            <h3 class="mb-1 truncate text-sm font-semibold text-foreground">{{ $i['title'] }}</h3>
                            <p class="mb-2 line-clamp-2 text-xs text-muted-foreground">{{ $i['description'] ?? '' }}</p>
                            <span class="mb-3 text-xs text-muted-foreground">{{ $i['created_date_time'] ?? '' }}</span>

                            {{-- Status Badge --}}
                            <div class="mb-3">
                                @if (($i['is_active'] ?? 0) == 1)
                                    <x-ui.badge title="Active" type="primary" />
                                @else
                                    <x-ui.badge title="Not Active" type="danger" />
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="mt-auto flex gap-1">
                                <a href="{{ route('admin.gallery.show', $i['id']) }}"
                                    class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-button bg-primary px-3 py-2 text-xs font-medium text-primary-foreground hover:bg-primary/90">
                                    View
                                </a>
                                <a href="{{ route('admin.gallery.edit', $i['id']) }}"
                                    class="inline-flex flex-1 cursor-pointer items-center justify-center rounded-button bg-warning px-3 py-2 text-xs font-medium text-warning-foreground hover:bg-warning/90">
                                    Edit
                                </a>
                                <form action="{{ route('admin.gallery.destroy', $i['id']) }}" method="POST" class="flex flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        @click="if(!confirm('Are you sure you want to delete this? This action cannot be undone.')) $event.preventDefault()"
                                        class="inline-flex w-full cursor-pointer items-center justify-center rounded-button bg-destructive px-3 py-2 text-xs font-medium text-destructive-foreground hover:bg-destructive/90">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if (method_exists($data, 'hasPages') && $data->hasPages())
                <div class="mt-8">
                    {{ $data->links() }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="rounded-div bg-card p-8 text-center shadow-sm">
                <p class="text-lg text-muted-foreground">No gallery items found.</p>
                <p class="mt-2 text-sm text-muted-foreground">Click "Add New" to create your first gallery item.</p>
            </div>
        @endif
    </x-admin.page>
</x-layout.admin.app>
