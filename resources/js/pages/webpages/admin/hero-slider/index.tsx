import { Head, usePage } from '@inertiajs/react';
import { Eye, Pencil, Trash2 } from 'lucide-react';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import Button from '@/components/ui/button/button';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface HeroSliderData {
    id: number;
    heading: string;
    badge_text: string | null;
    is_active: number;
    sort_order: number;
    background_image: string;
}

interface PageProps extends SharedData {
    data: HeroSliderData[];
}

export default function Index() {
    const data = usePage<PageProps>().props.data || [];

    const thead = [
        { title: '#', className: 'p-3' },
        { title: 'Image', className: 'p-3' },
        { title: 'Heading', className: 'p-3' },
        { title: 'Badge', className: 'p-3' },
        { title: 'Order', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
        { title: 'Edit', className: 'p-3' },
        { title: 'Delete', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Hero Sliders" />

            <ButtonCreate href={route('admin.hero-slider.create')} text="Add New" />

            <TableCard>
                <Table>
                    <THead data={thead} />
                    <TBody>
                        {data.map((item, index) => (
                            <tr key={item.id} className="border-t border-border">
                                <td className="p-3">{index + 1}</td>
                                <td className="p-3">
                                    {item.background_image && (
                                        <img src={item.background_image} alt="" width={80} className="rounded-div object-cover" />
                                    )}
                                </td>
                                <td className="p-3">{item.heading}</td>
                                <td className="p-3">{item.badge_text || '—'}</td>
                                <td className="p-3">{item.sort_order}</td>
                                <td className="p-3">{item.is_active == 1 ? 'Active' : 'Inactive'}</td>
                                <td className="p-3">
                                    <TextLink href={route('admin.hero-slider.show', item.id)}>
                                        <Eye className="h-4 w-4" />
                                    </TextLink>
                                </td>
                                <td className="p-3">
                                    <TextLink href={route('admin.hero-slider.edit', item.id)}>
                                        <Pencil className="h-4 w-4" />
                                    </TextLink>
                                </td>
                                <td className="p-3">
                                    <Button
                                        method="delete"
                                        href={route('admin.hero-slider.destroy', item.id)}
                                        style="destructive"
                                        size="small"
                                        confirmTitle="Delete this slider?"
                                        confirmText="This action cannot be undone."
                                        confirmButtonText="Yes, delete"
                                    >
                                        <Trash2 className="h-4 w-4" />
                                    </Button>
                                </td>
                            </tr>
                        ))}
                    </TBody>
                </Table>
            </TableCard>
        </AppLayout>
    );
}
