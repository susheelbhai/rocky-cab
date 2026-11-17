import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { useFormHandler } from '@/lib/use-form-handler';
import type { FareRow } from './types';

type FareEntry = { vehicle_id: number; amount: number };

type FareForm = {
    fares: FareEntry[];
    [key: string]: unknown;
};

export default function FareMatrixSection({ routeId, fares }: { routeId: number; fares: FareRow[] }) {
    const buildFares = (values: Record<string, unknown>): FareEntry[] =>
        fares
            .filter((fare) => {
                const value = values[`fare_${fare.vehicle_id}`];
                return value !== '' && value !== null && value !== undefined;
            })
            .map((fare) => ({ vehicle_id: fare.vehicle_id, amount: Number(values[`fare_${fare.vehicle_id}`]) }));

    const initialValues: FareForm = { fares: [] };
    fares.forEach((fare) => {
        initialValues[`fare_${fare.vehicle_id}`] = fare.amount ?? '';
    });
    initialValues.fares = buildFares(initialValues);

    const { submit, inputDivData, processing, data, setData } = useFormHandler<FareForm>({
        url: route('admin.cab.routes.fares.sync', routeId),
        initialValues,
        method: 'PUT',
    });

    const syncedInputDivData = {
        ...inputDivData,
        setData: (key: string, value: unknown) => {
            setData(key, value as never);
            setData('fares', buildFares({ ...data, [key]: value }) as never);
        },
    };

    return (
        <div className="mt-6 rounded-div border border-border bg-card">
            <h2 className="p-6 pb-0 text-lg font-semibold text-foreground">Fare Matrix</h2>
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Save Fares">
                {fares.length === 0 && <div className="text-muted-foreground">Add a vehicle to set fares.</div>}
                {fares.map((fare) => (
                    <InputDiv
                        key={fare.vehicle_id}
                        type="number"
                        label={`${fare.vehicle_name} (₹)`}
                        name={`fare_${fare.vehicle_id}`}
                        inputDivData={syncedInputDivData}
                    />
                ))}
                {inputDivData.errors.fares && <div className="text-sm text-destructive">{inputDivData.errors.fares[0]}</div>}
            </FormContainer>
        </div>
    );
}
