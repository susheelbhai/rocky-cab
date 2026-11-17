import { Trash2 } from 'lucide-react';
import Button from '@/components/ui/button/button';

export default function EnquiryActions({ id }: { id: number }) {
    return (
        <div className="mt-4">
            <Button
                method="delete"
                href={route('admin.cab.enquiries.destroy', id)}
                style="destructive"
                size="small"
                confirmTitle="Delete this enquiry?"
                confirmText="This action cannot be undone."
                confirmButtonText="Yes, delete"
            >
                <Trash2 className="h-4 w-4" />
            </Button>
        </div>
    );
}
