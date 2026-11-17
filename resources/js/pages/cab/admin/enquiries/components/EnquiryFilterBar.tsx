import { router } from '@inertiajs/react';
import { InputDiv } from '@/components/form/container/input-div';
import type { EnquiryFilters, SelectOption } from './types';

export default function EnquiryFilterBar({
    filters,
    statusOptions,
}: {
    filters: EnquiryFilters;
    statusOptions: SelectOption[];
}) {
    const inputDivData = {
        data: { status: filters.status ?? '' } as Record<string, unknown>,
        setData: (_key: string, value: unknown) => {
            router.get(
                route('admin.cab.enquiries.index'),
                value ? { status: value as string } : {},
                { preserveState: true, preserveScroll: true },
            );
        },
        errors: {} as Record<string, string[]>,
    };

    return (
        <div className="mt-4 max-w-xs">
            <InputDiv type="select" label="Status" name="status" inputDivData={inputDivData} options={statusOptions} />
        </div>
    );
}
