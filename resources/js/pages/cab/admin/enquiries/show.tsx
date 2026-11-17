import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type SharedData } from '@/types';
import EnquiryActions from './components/EnquiryActions';
import EnquiryDetailsTable from './components/EnquiryDetailsTable';
import EnquiryStatusForm from './components/EnquiryStatusForm';
import type { EnquiryDetail, SelectOption } from './components/types';

interface PageProps extends SharedData {
    data: EnquiryDetail;
    statusOptions: SelectOption[];
}

export default function Show() {
    const { data, statusOptions } = usePage<PageProps>().props;

    return (
        <AppLayout>
            <Head title={`Enquiry #${data.id}`} />
            <EnquiryDetailsTable data={data} />
            <EnquiryStatusForm key={data.status} id={data.id} status={data.status} statusOptions={statusOptions} />
            <EnquiryActions id={data.id} />
        </AppLayout>
    );
}
