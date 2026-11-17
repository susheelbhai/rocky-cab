import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import { type SharedData } from '@/types';
import { type HeroSliderData, type HeroSliderFormType, type PositionOptions } from './components/types';
import FeaturesRepeater from './components/FeaturesRepeater';

interface PageProps extends SharedData {
    data: HeroSliderData;
    positionOptions: PositionOptions;
}

export default function Edit() {
    const { data, positionOptions } = usePage<PageProps>().props as unknown as PageProps;

    const initialValues: HeroSliderFormType = {
        badge_text: data?.badge_text || '',
        heading: data?.heading || '',
        description: data?.description || '',
        heading_color: data?.heading_color || '#1e293b',
        description_color: data?.description_color || '#475569',
        badge_color: data?.badge_color || '#3b82f6',
        badge_bg_color: data?.badge_bg_color || '#eff6ff',
        button1_text: data?.button1_text || '',
        button1_url: data?.button1_url || '',
        button1_style: data?.button1_style || 'filled',
        button1_target: data?.button1_target || '_self',
        button2_text: data?.button2_text || '',
        button2_url: data?.button2_url || '',
        button2_style: data?.button2_style || 'outline',
        button2_target: data?.button2_target || '_self',
        text_position_x: data?.text_position_x || 'left',
        text_position_y: data?.text_position_y || 'center',
        text_width: data?.text_width || '50',
        text_offset_x: data?.text_offset_x || '',
        text_offset_y: data?.text_offset_y || '',
        text_alignment: data?.text_alignment || 'left',
        buttons_position: data?.buttons_position || 'below_text',
        buttons_offset_x: data?.buttons_offset_x || '',
        buttons_offset_y: data?.buttons_offset_y || '',
        foreground_position_x: data?.foreground_position_x || 'right',
        foreground_position_y: data?.foreground_position_y || 'center',
        foreground_width: data?.foreground_width || '40',
        foreground_offset_x: data?.foreground_offset_x || '',
        foreground_offset_y: data?.foreground_offset_y || '',
        overlay_color: data?.overlay_color || '',
        overlay_opacity: data?.overlay_opacity ?? 0,
        features: data?.features_json || [],
        sort_order: data?.sort_order ?? 0,
        is_active: data?.is_active ?? 1,
        background_image: data?.background_image || '',
        foreground_image: data?.foreground_image || '',
    };

    const { submit, inputDivData, processing, data: formData, setData } = useFormHandler<HeroSliderFormType>({
        url: route('admin.hero-slider.update', data?.id),
        initialValues,
        method: 'PUT',
    });

    return (
        <AppLayout>
            <Head title="Edit Hero Slider" />
            <FormContainer onSubmit={submit} processing={processing}>
                {/* Content */}
                <InputDiv type="text" label="Badge Text" name="badge_text" inputDivData={inputDivData} />
                <InputDiv type="text" label="Heading" name="heading" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />

                {/* Images */}
                <InputDiv type="image" label="Background Image" name="background_image" inputDivData={inputDivData} />
                <InputDiv type="image" label="Foreground Image (Optional)" name="foreground_image" inputDivData={inputDivData} />

                {/* Colors */}
                <InputDiv type="color" label="Heading Color" name="heading_color" inputDivData={inputDivData} />
                <InputDiv type="color" label="Description Color" name="description_color" inputDivData={inputDivData} />
                <InputDiv type="color" label="Badge Text Color" name="badge_color" inputDivData={inputDivData} />
                <InputDiv type="color" label="Badge Background Color" name="badge_bg_color" inputDivData={inputDivData} />

                {/* Button 1 */}
                <InputDiv type="text" label="Button 1 Text" name="button1_text" inputDivData={inputDivData} />
                <InputDiv type="text" label="Button 1 URL" name="button1_url" inputDivData={inputDivData} placeholder="/product or https://example.com" />
                <InputDiv type="select" label="Button 1 Style" name="button1_style" inputDivData={inputDivData} options={positionOptions.button_styles} />
                <InputDiv type="select" label="Button 1 Target" name="button1_target" inputDivData={inputDivData} options={positionOptions.button_targets} />

                {/* Button 2 */}
                <InputDiv type="text" label="Button 2 Text" name="button2_text" inputDivData={inputDivData} />
                <InputDiv type="text" label="Button 2 URL" name="button2_url" inputDivData={inputDivData} placeholder="/product or https://example.com" />
                <InputDiv type="select" label="Button 2 Style" name="button2_style" inputDivData={inputDivData} options={positionOptions.button_styles} />
                <InputDiv type="select" label="Button 2 Target" name="button2_target" inputDivData={inputDivData} options={positionOptions.button_targets} />

                {/* Text Positioning */}
                <InputDiv type="select" label="Text Position X" name="text_position_x" inputDivData={inputDivData} options={positionOptions.text_position_x} />
                <InputDiv type="select" label="Text Position Y" name="text_position_y" inputDivData={inputDivData} options={positionOptions.text_position_y} />
                <InputDiv type="text" label="Text Width (%)" name="text_width" inputDivData={inputDivData} />
                <InputDiv type="text" label="Text Offset X" name="text_offset_x" inputDivData={inputDivData} />
                <InputDiv type="text" label="Text Offset Y" name="text_offset_y" inputDivData={inputDivData} />
                <InputDiv type="select" label="Text Alignment" name="text_alignment" inputDivData={inputDivData} options={positionOptions.text_alignment} />

                {/* Button Positioning */}
                <InputDiv type="select" label="Buttons Position" name="buttons_position" inputDivData={inputDivData} options={positionOptions.buttons_position} />
                <InputDiv type="text" label="Buttons Offset X" name="buttons_offset_x" inputDivData={inputDivData} />
                <InputDiv type="text" label="Buttons Offset Y" name="buttons_offset_y" inputDivData={inputDivData} />

                {/* Foreground Image Positioning */}
                <InputDiv type="select" label="Foreground Position X" name="foreground_position_x" inputDivData={inputDivData} options={positionOptions.foreground_position_x} />
                <InputDiv type="select" label="Foreground Position Y" name="foreground_position_y" inputDivData={inputDivData} options={positionOptions.foreground_position_y} />
                <InputDiv type="text" label="Foreground Width (%)" name="foreground_width" inputDivData={inputDivData} />
                <InputDiv type="text" label="Foreground Offset X" name="foreground_offset_x" inputDivData={inputDivData} />
                <InputDiv type="text" label="Foreground Offset Y" name="foreground_offset_y" inputDivData={inputDivData} />

                {/* Overlay */}
                <InputDiv type="color" label="Overlay Color" name="overlay_color" inputDivData={inputDivData} />
                <InputDiv type="number" label="Overlay Opacity (0-100)" name="overlay_opacity" inputDivData={inputDivData} />

                {/* Features Repeater */}
                <FeaturesRepeater
                    features={formData.features}
                    onChange={(features) => setData('features', features)}
                />

                {/* Meta */}
                <InputDiv type="number" label="Sort Order" name="sort_order" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
