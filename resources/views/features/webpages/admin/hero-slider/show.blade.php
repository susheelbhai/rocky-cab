<x-layout.admin.app>
    <x-slot name="head">
        <title>Hero Slider Detail | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Hero Slider Detail">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Heading" />
                    <x-table.element.td :data="$data->heading" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Badge Text" />
                    <x-table.element.td :data="$data->badge_text ?? '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Description" />
                    <x-table.element.td :data="$data->description ?? '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Background Image" />
                    <x-table.element.td>
                        @if ($data->background_image)
                            <img src="{{ $data->background_image }}" class="max-w-xs rounded-div" alt="">
                        @else
                            —
                        @endif
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Foreground Image" />
                    <x-table.element.td>
                        @if ($data->foreground_image)
                            <img src="{{ $data->foreground_image }}" class="max-w-xs rounded-div" alt="">
                        @else
                            —
                        @endif
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Button 1" />
                    <x-table.element.td :data="$data->button1_text ? $data->button1_text . ' → ' . $data->button1_url . ' (' . $data->button1_style . ', ' . $data->button1_target . ')' : '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Button 2" />
                    <x-table.element.td :data="$data->button2_text ? $data->button2_text . ' → ' . $data->button2_url . ' (' . $data->button2_style . ', ' . $data->button2_target . ')' : '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Text Position" />
                    <x-table.element.td :data="$data->text_position_x . ' / ' . $data->text_position_y . ' (width: ' . $data->text_width . '%, align: ' . $data->text_alignment . ')'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Foreground Position" />
                    <x-table.element.td :data="$data->foreground_position_x . ' / ' . $data->foreground_position_y . ' (width: ' . $data->foreground_width . '%)'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Colors" />
                    <x-table.element.td>
                        <span class="mr-4">Heading: <span style="color: {{ $data->heading_color }}">{{ $data->heading_color }}</span></span>
                        <span class="mr-4">Desc: <span style="color: {{ $data->description_color }}">{{ $data->description_color }}</span></span>
                        <span>Badge: <span style="color: {{ $data->badge_color }}; background-color: {{ $data->badge_bg_color }}; padding: 2px 6px; border-radius: 4px;">{{ $data->badge_color }}</span></span>
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Overlay" />
                    <x-table.element.td :data="$data->overlay_color ? $data->overlay_color . ' at ' . $data->overlay_opacity . '%' : 'None'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Features" />
                    <x-table.element.td>
                        @if (!empty($data->features_json))
                            @foreach ($data->features_json as $feature)
                                <span class="mr-3"><i class="{{ $feature['icon'] ?? '' }}"></i> {{ $feature['label'] ?? '' }}</span>
                            @endforeach
                        @else
                            —
                        @endif
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Sort Order" />
                    <x-table.element.td :data="$data->sort_order" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Status" />
                    <x-table.element.td>
                        @if ($data->is_active)
                            <x-ui.badge title="Active" type="primary" />
                        @else
                            <x-ui.badge title="Inactive" type="danger" />
                        @endif
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Created" />
                    <x-table.element.td :data="$data->created_date" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.td colspan="2">
                        <a href="{{ route('admin.hero-slider.edit', $data->id) }}"
                           class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Slider
                        </a>
                    </x-table.element.td>
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>
