import { Head, usePage } from '@inertiajs/react';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import TextLink from '@/components/ui/button/text-link';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import { type HeroSliderData } from './components/types';

interface PageProps extends SharedData {
    data: HeroSliderData;
}

export default function Show() {
    const { data } = usePage<PageProps>().props as unknown as PageProps;

    return (
        <AppLayout>
            <Head title="Hero Slider Detail" />

            <TableCard>
                <Table>
                    <TBody>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Heading</td>
                            <td className="p-3">{data.heading}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Badge Text</td>
                            <td className="p-3">{data.badge_text || '—'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Description</td>
                            <td className="p-3">{data.description || '—'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Background Image</td>
                            <td className="p-3">
                                {data.background_image && (
                                    <img src={data.background_image} alt="" className="max-w-xs rounded-div" />
                                )}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Foreground Image</td>
                            <td className="p-3">
                                {data.foreground_image ? (
                                    <img src={data.foreground_image} alt="" className="max-w-xs rounded-div" />
                                ) : '—'}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Button 1</td>
                            <td className="p-3">
                                {data.button1_text ? `${data.button1_text} → ${data.button1_url} (${data.button1_style}, ${data.button1_target})` : '—'}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Button 2</td>
                            <td className="p-3">
                                {data.button2_text ? `${data.button2_text} → ${data.button2_url} (${data.button2_style}, ${data.button2_target})` : '—'}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Text Position</td>
                            <td className="p-3">{data.text_position_x} / {data.text_position_y} (width: {data.text_width}%, align: {data.text_alignment})</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Foreground Position</td>
                            <td className="p-3">{data.foreground_position_x} / {data.foreground_position_y} (width: {data.foreground_width}%)</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Colors</td>
                            <td className="p-3">
                                <span className="mr-4">Heading: <span style={{ color: data.heading_color }}>{data.heading_color}</span></span>
                                <span className="mr-4">Desc: <span style={{ color: data.description_color }}>{data.description_color}</span></span>
                                <span>Badge: <span style={{ color: data.badge_color, backgroundColor: data.badge_bg_color, padding: '2px 6px', borderRadius: '4px' }}>{data.badge_color}</span></span>
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Overlay</td>
                            <td className="p-3">{data.overlay_color ? `${data.overlay_color} at ${data.overlay_opacity}%` : 'None'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Features</td>
                            <td className="p-3">
                                {data.features_json && data.features_json.length > 0
                                    ? data.features_json.map((f, i) => <span key={i} className="mr-3">{f.icon}: {f.label}</span>)
                                    : '—'}
                            </td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Sort Order</td>
                            <td className="p-3">{data.sort_order}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Status</td>
                            <td className="p-3">{data.is_active == 1 ? 'Active' : 'Inactive'}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3 font-medium text-muted-foreground">Created</td>
                            <td className="p-3">{data.created_date}</td>
                        </tr>
                        <tr className="border-t border-border">
                            <td className="p-3" colSpan={2}>
                                <TextLink href={route('admin.hero-slider.edit', data.id)}>
                                    <span className="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm text-primary-foreground">Edit Slider</span>
                                </TextLink>
                            </td>
                        </tr>
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
