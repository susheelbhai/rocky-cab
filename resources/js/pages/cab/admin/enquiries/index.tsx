import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import EnquiryExportBar from './components/EnquiryExportBar';
import EnquiryFilterBar from './components/EnquiryFilterBar';
import EnquiryTable from './components/EnquiryTable';
import type { EnquiryFilters, EnquiryRow, Paginated, SelectOption } from './components/types';

interface PageProps extends SharedData {
    data: Paginated<EnquiryRow>;
    filters: EnquiryFilters;
    statusOptions: SelectOption[];
}

export default function Index() {
    const { data, filters, statusOptions } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title="Booking Enquiries" />
            <EnquiryExportBar />
            <EnquiryFilterBar filters={filters} statusOptions={statusOptions} />
            <EnquiryTable data={data} />
        </AppLayout>
    );
}
