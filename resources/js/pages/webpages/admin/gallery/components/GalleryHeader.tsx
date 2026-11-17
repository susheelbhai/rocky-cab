import { Edit, Trash2 } from 'lucide-react';
import Button from '@/components/ui/button/button';

interface GalleryItem {
    id: number;
    title: string;
    description: string;
    created_date_time: string;
}

interface GalleryHeaderProps {
    item: GalleryItem;
}

export function GalleryHeader({ item }: GalleryHeaderProps) {
    return (
        <div className="mb-6 flex items-center justify-between border-b">
            <div className="p-6">
                <h1 className="mb-1 text-3xl font-bold text-gray-800">
                    {item.title}
                </h1>
                <span className="text-gray-600">{item.description}</span>
                <span className="mt-1 block text-sm text-gray-500">
                    {item.created_date_time}
                </span>
            </div>
            <div className="flex gap-2 pr-6">
                <Button
                    className="bg-yellow-600 px-3 py-2 text-white hover:bg-yellow-700"
                    href={route('admin.gallery.edit', item.id)}
                >
                    <span className="flex items-center justify-center gap-1">
                        <Edit className="h-4 w-4" />
                        Edit
                    </span>
                </Button>
                <Button
                    method="delete"
                    className="bg-red-600 px-3 py-2 text-white hover:bg-red-700"
                    href={route('admin.gallery.destroy', item.id)}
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
    );
}

