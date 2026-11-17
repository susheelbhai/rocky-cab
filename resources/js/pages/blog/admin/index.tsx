import { Head, usePage } from '@inertiajs/react';
import { Eye } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import SortableRow from '@/components/table/sortable-row';
import SortableTableWrapper from '@/components/table/sortable-table-wrapper';
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import TextLink from '@/components/ui/button/text-link';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface BlogData {
    id: number;
    title: string;
    category: string;
    short_description: string;
    display_img: string;
    is_active: number;
    sort_order: number;
}

interface BlogIndexPageProps extends SharedData {
    data: {
        data: BlogData[];
        [key: string]: unknown;
    };
}

export default function Index() {
    const data = usePage<BlogIndexPageProps>().props.data;
    const items = data?.data || [];

    const thead = [
        { title: '', className: 'w-10 p-3' },
        { title: 'Title', className: 'p-3' },
        { title: 'Category', className: 'p-3' },
        { title: 'Description', className: 'p-3' },
        { title: 'Image', className: 'p-3' },
        { title: 'Status', className: 'p-3' },
        { title: 'View', className: 'p-3' },
    ];

    return (
        <AppLayout>
            <Head title="Blog" />
            <ButtonCreate href={route('admin.blog.create')} text="Add New" />

            <SortableTableWrapper items={items} reorderUrl={route('admin.blog.reorder')}>
                {(sortedItems) => (
                    <TableCard>
                        <Table>
                            <THead data={thead} />
                            <TBody>
                                {sortedItems.map((blog) => (
                                    <SortableRow key={blog.id} id={blog.id}>
                                        <td className="p-3">{blog.title}</td>
                                        <td className="p-3">{blog.category}</td>
                                        <td className="p-3">{blog.short_description}</td>
                                        <td className="p-3">
                                            {blog.display_img && <img src={blog.display_img} alt="" width={48} />}
                                        </td>
                                        <td className="p-3">{blog.is_active == 1 ? 'active' : 'inactive'}</td>
                                        <td className="p-3">
                                            <TextLink href={route('admin.blog.show', blog.id)}>
                                                <Eye className="h-4 w-4" />
                                            </TextLink>
                                        </td>
                                    </SortableRow>
                                ))}
                            </TBody>
                        </Table>
                        <Pagination data={data} />
                    </TableCard>
                )}
            </SortableTableWrapper>
        </AppLayout>
    );
}
