import { router } from '@inertiajs/react';
import { popAlert } from '@/components/ui/alert/pop-alert';

export interface ConfirmOptions {
    confirmTitle?: string;
    confirmText?: string;
    confirmButtonText?: string;
}

export const handleDelete = async (action: string, options?: ConfirmOptions): Promise<void> => {
    const confirmed = await popAlert.confirm({
        title: options?.confirmTitle || 'Are you sure?',
        text: options?.confirmText || "You won't be able to revert this!",
        icon: 'warning',
        confirmButtonText: options?.confirmButtonText || 'Yes, delete it!',
        variant: 'destructive',
    });

    if (confirmed) {
        router.delete(action, {
            onSuccess: (page) => {
                const flash = (page as any).props?.flash;
                if (flash?.error) {
                    popAlert.error({ title: 'Error!', text: flash.error });
                    return;
                }
                popAlert.success({ title: 'Deleted!', text: flash?.success || 'Record has been deleted.' });
            },
            onError: () => {
                popAlert.error({ title: 'Error!', text: 'Failed to delete the record.' });
            },
        });
    }
};

export const handleSubmit = async (action: string, options?: ConfirmOptions, data?: Record<string, unknown>): Promise<void> => {
    const confirmed = await popAlert.confirm({
        title: options?.confirmTitle || 'Are you sure?',
        text: options?.confirmText || "You won't be able to revert this!",
        icon: 'warning',
        confirmButtonText: options?.confirmButtonText || 'Yes, Submit it!',
    });

    if (confirmed) {
        router.post(
            action,
            data || {},
            {
                onSuccess: (page) => {
                    const flash = (page as any).props?.flash;
                    if (flash?.error) {
                        popAlert.error({ title: 'Error!', text: flash.error });
                        return;
                    }
                    popAlert.success({ title: 'Submitted!', text: flash?.success || 'Record has been submitted.' });
                },
                onError: () => {
                    popAlert.error({ title: 'Error!', text: 'Failed to submit the record.' });
                },
            },
        );
    }
};
