import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { popAlert } from '@/components/ui/alert/pop-alert';
import { useFormHandler } from '@/lib/use-form-handler';
import type { SelectOption, StatusForm } from './types';

export default function EnquiryStatusForm({
    id,
    status,
    statusOptions,
}: {
    id: number;
    status: string;
    statusOptions: SelectOption[];
}) {
    const initialValues: StatusForm = { status };

    const { submit, inputDivData, processing } = useFormHandler<StatusForm>({
        url: route('admin.cab.enquiries.status', id),
        initialValues,
        method: 'PATCH',
    });

    const handleSubmit = async (e: React.FormEvent<HTMLFormElement>) => {
        e.preventDefault();
        const confirmed = await popAlert.confirm({
            title: 'Change status?',
            text: 'The enquiry status will be updated.',
            icon: 'warning',
            confirmButtonText: 'Yes, update',
        });
        if (confirmed) {
            submit(e);
        }
    };

    return (
        <div className="mt-6 rounded-div border border-border bg-card">
            <FormContainer onSubmit={handleSubmit} processing={processing} buttonLabel="Update Status">
                <InputDiv type="select" label="Status" name="status" inputDivData={inputDivData} options={statusOptions} />
            </FormContainer>
        </div>
    );
}
