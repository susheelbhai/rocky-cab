import { Head, usePage } from '@inertiajs/react';
import { Edit, Eye, Trash2 } from 'lucide-react';
import Button from '@/components/ui/button/button';
import Pagination from '@/components/table/pagination';
import ButtonCreate from '@/components/ui/button/button-create';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';

interface GalleryItem {
    id: number;
    title: string;
    description: string;
    created_date_time: string;
    media?: Array<{
        id: number;
        name: string;
        original_url: string;
    }>;
}

interface GalleryIndexPageProps extends SharedData {
    data: {
        data: GalleryItem[];
        [key: string]: unknown;
    };
}

export default function Dashboard() {
    const data = usePage<GalleryIndexPageProps>().props.data;
    const items = data?.data || [];

    return (
        <AppLayout title="Gallery">
            <Head title="Gallery" />
            <div className="mb-6">
                <ButtonCreate
                    href={route('admin.gallery.create')}
                    text="Add New"
                />
            </div>

            {items.length > 0 ? (
                <>
                    <div className="grid grid-cols-2 gap-4 lg:grid-cols-3 xl:grid-cols-4">
                        {items.map((item: GalleryItem) => (
                            <div
                                key={item.id}
                                className="flex flex-col overflow-hidden rounded-div bg-white shadow-md transition-shadow hover:shadow-lg"
                            >
                                {/* Images Grid */}
                                <div className="relative h-48 bg-gray-200">
                                    {item.media && item.media.length > 0 ? (
                                        <div className="grid h-full grid-cols-2 gap-1 p-1">
                                            {item.media
                                                .slice(0, 4)
                                                .map(
                                                    (
                                                        media,
                                                        index: number,
                                                    ) => (
                                                        <div
                                                            key={media.id}
                                                            className={`relative overflow-hidden bg-gray-100 ${
                                                                item.media
                                                                    .length ===
                                                                1
                                                                    ? 'col-span-2'
                                                                    : ''
                                                            } ${
                                                                item.media
                                                                    .length ===
                                                                    3 &&
                                                                index === 0
                                                                    ? 'col-span-2'
                                                                    : ''
                                                            }`}
                                                        >
                                                            <img
                                                                src={
                                                                    media.original_url
                                                                }
                                                                alt={media.name}
                                                                className="h-full w-full object-cover"
                                                            />
                                                            {/* Show count overlay on last image if more than 4 */}
                                                            {index === 3 &&
                                                                item.media
                                                                    .length >
                                                                    4 && (
                                                                    <div className="bg-opacity-60 absolute inset-0 flex items-center justify-center bg-black">
                                                                        <span className="text-2xl font-bold text-white">
                                                                            +
                                                                            {item
                                                                                .media
                                                                                .length -
                                                                                4}
                                                                        </span>
                                                                    </div>
                                                                )}
                                                        </div>
                                                    ),
                                                )}
                                        </div>
                                    ) : (
                                        <div className="flex h-full w-full items-center justify-center text-gray-400">
                                            No Images
                                        </div>
                                    )}
                                    {/* Image count badge */}
                                    {item.media && item.media.length > 0 && (
                                        <div className="bg-opacity-70 absolute top-2 right-2 rounded bg-black px-2 py-1 text-xs font-semibold text-white">
                                            {item.media.length}{' '}
                                            {item.media.length === 1
                                                ? 'image'
                                                : 'images'}
                                        </div>
                                    )}
                                </div>

                                {/* Content */}
                                <div className="flex flex-1 flex-col p-4">
                                    <h3 className="mb-1 line-clamp-1 text-lg font-semibold text-gray-800">
                                        {item.title}
                                    </h3>
                                    <span className="mb-2 line-clamp-2 text-sm text-gray-600">
                                        {item.description}
                                    </span>
                                    <span className="mb-3 text-xs text-gray-500">
                                        {item.created_date_time}
                                    </span>

                                    {/* Actions */}
                                    <div className="mt-auto flex gap-1">
                                        <Button
                                            className="flex-1 bg-blue-600 py-2 text-white hover:bg-blue-700"
                                            href={route(
                                                'admin.gallery.show',
                                                item.id,
                                            )}
                                        >
                                            <span className="flex items-center justify-center gap-1">
                                                <Eye className="h-4 w-4" />
                                                View
                                            </span>
                                        </Button>
                                        <Button
                                            className="flex-1 bg-yellow-600 py-2 text-white hover:bg-yellow-700"
                                            href={route(
                                                'admin.gallery.edit',
                                                item.id,
                                            )}
                                        >
                                            <span className="flex items-center justify-center gap-1">
                                                <Edit className="h-4 w-4" />
                                                Edit
                                            </span>
                                        </Button>
                                        <Button
                                            method="delete"
                                            className="flex-1 bg-red-600 py-2 text-white hover:bg-red-700"
                                            href={route(
                                                'admin.gallery.destroy',
                                                item.id,
                                            )}
                                            confirmTitle="Delete this gallery item?"
                                            confirmText="This action cannot be undone."
                                            confirmButtonText="Yes, delete"
                                        >
                                            <span className="flex items-center justify-center gap-1">
                                                <Trash2 className="h-4 w-4" />
                                                Delete
                                            </span>
                                        </Button>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Pagination */}
                    {data?.links && (
                        <div className="mt-8">
                            <Pagination data={data} />
                        </div>
                    )}
                </>
            ) : (
                <div className="rounded-div bg-white p-8 text-center shadow">
                    <p className="text-lg text-gray-500">
                        No gallery items found.
                    </p>
                    <p className="mt-2 text-sm text-gray-400">
                        Click "Add New" to create your first gallery item.
                    </p>
                </div>
            )}
        </AppLayout>
    );
}

