{{-- Fleet detail layout v1 — gallery + details on the left, booking on the right --}}
@php
    $gallery = $data['gallery'] ?? [];
    $images = ! empty($gallery) ? $gallery : (! empty($data['display_img']) ? [$data['display_img']] : []);
    $checklists = ['Features' => $data['features'] ?? [], 'Inclusions' => $data['inclusions'] ?? [], 'Exclusions' => $data['exclusions'] ?? []];
@endphp
<section class="py-12 md:py-16">
    <x-container>
        <span class="text-xs font-bold uppercase tracking-widest text-primary">{{ $data['category_label'] }}</span>
        <h1 class="mt-2 mb-8 text-3xl font-black tracking-tight md:text-5xl">{{ $data['name'] }}</h1>
        <div class="grid gap-8 lg:grid-cols-5">
            <div class="space-y-6 lg:col-span-3">
                @relativeInclude('gallery.index')
                @if (! empty($data['description']))
                    <p class="text-muted-foreground">{{ $data['description'] }}</p>
                @endif
                @if (! empty($data['specs']))
                    <div class="overflow-hidden rounded-div border border-border bg-card">
                        <table class="w-full text-sm">
                            <tbody>
                                @foreach ($data['specs'] as $spec)
                                    <tr class="border-t border-border first:border-t-0">
                                        <td class="p-3 font-medium text-muted-foreground">{{ $spec['label'] }}</td>
                                        <td class="p-3 text-foreground">{{ $spec['value'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($checklists as $title => $items)
                        @if (! empty($items))
                            <div class="rounded-div border border-border bg-card p-5">
                                <h3 class="mb-3 text-lg font-bold text-card-foreground">{{ $title }}</h3>
                                <ul class="list-disc space-y-1 pl-5 text-sm text-muted-foreground">
                                    @foreach ($items as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-2">
                @relativeInclude('booking.index')
            </div>
        </div>
    </x-container>
</section>
