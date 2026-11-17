import { Pencil, Trash2 } from 'lucide-react';
import Button from '@/components/ui/button/button';
import TextLink from '@/components/ui/button/text-link';

export default function VehicleActions({ id }: { id: number }) {
    return (
        <div className="mt-4 flex items-center gap-3">
            <TextLink href={route('admin.cab.vehicles.edit', id)}>
                <Pencil className="h-4 w-4" />
            </TextLink>
            <Button
                method="delete"
                href={route('admin.cab.vehicles.destroy', id)}
                style="destructive"
                size="small"
                confirmTitle="Delete this vehicle?"
                confirmText="This action cannot be undone."
                confirmButtonText="Yes, delete"
            >
                <Trash2 className="h-4 w-4" />
            </Button>
        </div>
    );
}
