import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { useFormHandler } from '@/lib/use-form-handler';
import { type Status } from './types';

type FormType = {
    status: number;
};

interface Props {
    currentStatusId: number;
    statuses: Status[];
    updateUrl: string;
}

export default function StatusForm({ currentStatusId, statuses, updateUrl }: Props) {
    const initialValues: FormType = {
        status: currentStatusId,
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: updateUrl,
        initialValues,
        method: 'PUT',
    });

    const statusOptions = statuses.map((s) => ({ label: s.name, value: s.id }));

    return (
        <FormContainer onSubmit={submit} processing={processing} buttonLabel="Update Status">
            <InputDiv type="select" label="Status" name="status" inputDivData={inputDivData} options={statusOptions} />
        </FormContainer>
    );
}
