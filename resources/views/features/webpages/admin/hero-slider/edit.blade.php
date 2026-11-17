<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Hero Slider | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Edit Hero Slider" action="{{ route('admin.hero-slider.update', $data->id) }}" method="POST">
        @method('PUT')
        {{-- Content --}}
        <x-form.element.input1 name="badge_text" label="Badge Text" type="text" div="2" :value="$data->badge_text" />
        <x-form.element.input1 name="heading" label="Heading" type="text" div="2" :value="$data->heading" />
        <x-form.element.input1 name="description" label="Description" type="textarea" div="1" :value="$data->description" />

        {{-- Images --}}
        <x-form.element.input-img name="background_image" label="Background Image" type="image" div="2" ratio="56.25" :value="$data->background_image" />
        <x-form.element.input-img name="foreground_image" label="Foreground Image (Optional)" type="image" div="2" ratio="56.25" :value="$data->foreground_image" />

        {{-- Colors --}}
        <x-form.element.input1 name="heading_color" label="Heading Color" type="color" div="2" :value="$data->heading_color" />
        <x-form.element.input1 name="description_color" label="Description Color" type="color" div="2" :value="$data->description_color" />
        <x-form.element.input1 name="badge_color" label="Badge Text Color" type="color" div="2" :value="$data->badge_color" />
        <x-form.element.input1 name="badge_bg_color" label="Badge Background Color" type="color" div="2" :value="$data->badge_bg_color" />

        {{-- Button 1 --}}
        <x-form.element.input1 name="button1_text" label="Button 1 Text" type="text" div="2" :value="$data->button1_text" />
        <x-form.element.input1 name="button1_url" label="Button 1 URL" type="text" div="2" :value="$data->button1_url" placeholder="/product or https://example.com" />
        <x-form.element.input1 name="button1_style" label="Button 1 Style" type="select" div="2" :value="$data->button1_style" :options="collect([['label' => 'Filled', 'value' => 'filled'], ['label' => 'Outline', 'value' => 'outline']])" />
        <x-form.element.input1 name="button1_target" label="Button 1 Target" type="select" div="2" :value="$data->button1_target" :options="collect([['label' => 'Same Tab', 'value' => '_self'], ['label' => 'New Tab', 'value' => '_blank']])" />

        {{-- Button 2 --}}
        <x-form.element.input1 name="button2_text" label="Button 2 Text" type="text" div="2" :value="$data->button2_text" />
        <x-form.element.input1 name="button2_url" label="Button 2 URL" type="text" div="2" :value="$data->button2_url" placeholder="/product or https://example.com" />
        <x-form.element.input1 name="button2_style" label="Button 2 Style" type="select" div="2" :value="$data->button2_style" :options="collect([['label' => 'Filled', 'value' => 'filled'], ['label' => 'Outline', 'value' => 'outline']])" />
        <x-form.element.input1 name="button2_target" label="Button 2 Target" type="select" div="2" :value="$data->button2_target" :options="collect([['label' => 'Same Tab', 'value' => '_self'], ['label' => 'New Tab', 'value' => '_blank']])" />

        {{-- Text Positioning --}}
        <x-form.element.input1 name="text_position_x" label="Text Position X" type="select" div="2" :value="$data->text_position_x" :options="collect([['label' => 'Left', 'value' => 'left'], ['label' => 'Center', 'value' => 'center'], ['label' => 'Right', 'value' => 'right']])" />
        <x-form.element.input1 name="text_position_y" label="Text Position Y" type="select" div="2" :value="$data->text_position_y" :options="collect([['label' => 'Top', 'value' => 'top'], ['label' => 'Center', 'value' => 'center'], ['label' => 'Bottom', 'value' => 'bottom']])" />
        <x-form.element.input1 name="text_width" label="Text Width (%)" type="text" div="2" :value="$data->text_width" />
        <x-form.element.input1 name="text_offset_x" label="Text Offset X" type="text" div="2" :value="$data->text_offset_x" />
        <x-form.element.input1 name="text_offset_y" label="Text Offset Y" type="text" div="2" :value="$data->text_offset_y" />
        <x-form.element.input1 name="text_alignment" label="Text Alignment" type="select" div="2" :value="$data->text_alignment" :options="collect([['label' => 'Left', 'value' => 'left'], ['label' => 'Center', 'value' => 'center'], ['label' => 'Right', 'value' => 'right']])" />

        {{-- Button Positioning --}}
        <x-form.element.input1 name="buttons_position" label="Buttons Position" type="select" div="2" :value="$data->buttons_position" :options="collect([['label' => 'Below Text', 'value' => 'below_text'], ['label' => 'Custom', 'value' => 'custom']])" />
        <x-form.element.input1 name="buttons_offset_x" label="Buttons Offset X" type="text" div="2" :value="$data->buttons_offset_x" />
        <x-form.element.input1 name="buttons_offset_y" label="Buttons Offset Y" type="text" div="2" :value="$data->buttons_offset_y" />

        {{-- Foreground Image Positioning --}}
        <x-form.element.input1 name="foreground_position_x" label="Foreground Position X" type="select" div="2" :value="$data->foreground_position_x" :options="collect([['label' => 'Left', 'value' => 'left'], ['label' => 'Center', 'value' => 'center'], ['label' => 'Right', 'value' => 'right']])" />
        <x-form.element.input1 name="foreground_position_y" label="Foreground Position Y" type="select" div="2" :value="$data->foreground_position_y" :options="collect([['label' => 'Top', 'value' => 'top'], ['label' => 'Center', 'value' => 'center'], ['label' => 'Bottom', 'value' => 'bottom']])" />
        <x-form.element.input1 name="foreground_width" label="Foreground Width (%)" type="text" div="2" :value="$data->foreground_width" />
        <x-form.element.input1 name="foreground_offset_x" label="Foreground Offset X" type="text" div="2" :value="$data->foreground_offset_x" />
        <x-form.element.input1 name="foreground_offset_y" label="Foreground Offset Y" type="text" div="2" :value="$data->foreground_offset_y" />

        {{-- Overlay --}}
        <x-form.element.input1 name="overlay_color" label="Overlay Color" type="color" div="2" :value="$data->overlay_color" />
        <x-form.element.input1 name="overlay_opacity" label="Overlay Opacity (0-100)" type="number" div="2" :value="$data->overlay_opacity" />

        {{-- Features Repeater --}}
        <div class="col-span-12" x-data="featuresRepeater({{ json_encode($data->features_json ?? []) }})">
            <label class="text-sm font-medium text-foreground">Feature Highlights (optional)</label>
            <div class="mt-2 space-y-3">
                <template x-for="(item, index) in features" :key="index">
                    <div class="flex items-center gap-3 rounded-div border border-border bg-card p-3">
                        <i :class="item.icon" class="text-lg text-primary"></i>
                        <input type="text" x-model="item.icon" :name="'features['+index+'][icon]'" placeholder="Icon class (e.g. fas fa-star)" class="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
                        <input type="text" x-model="item.label" :name="'features['+index+'][label]'" placeholder="Label (e.g. Expert Team)" class="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary">
                        <button type="button" @click="features.splice(index, 1)" class="cursor-pointer rounded-button bg-destructive/10 p-2 text-destructive transition hover:bg-destructive/20">
                            <i class="fas fa-trash h-4 w-4"></i>
                        </button>
                    </div>
                </template>
            </div>
            <button type="button" @click="features.push({icon: '', label: ''})" class="mt-3 inline-flex cursor-pointer items-center gap-2 rounded-button border border-dashed border-primary/50 px-4 py-2 text-sm font-medium text-primary transition hover:border-primary hover:bg-primary/5">
                <i class="fas fa-plus"></i> Add Feature
            </button>
        </div>

        <script>
            function featuresRepeater(initial) {
                return { features: initial && initial.length ? initial : [] };
            }
        </script>

        {{-- Meta --}}
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" div="2" :value="$data->sort_order" />
        <x-form.element.input1 name="is_active" label="Status" type="switch" :value="$data->is_active" />
    </x-form.type.standard>
</x-layout.admin.app>
