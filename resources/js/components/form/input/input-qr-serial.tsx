import { useMemo } from 'react';
import { extractSerial } from '@/lib/extract-serial';
import InputQr from './input-qr';
import type { InputDivProps } from '../container/input-types';

export default function InputQrSerial(props: InputDivProps) {
    const { inputDivData, ...rest } = props;

    const wrappedInputDivData = useMemo(() => {
        if (!inputDivData) return inputDivData;

        return {
            ...inputDivData,
            setData: (key: string, value: unknown) => {
                const transformed = typeof value === 'string' ? extractSerial(value) : value;
                inputDivData.setData(key, transformed);
            },
        };
    }, [inputDivData]);

    return <InputQr {...rest} inputDivData={wrappedInputDivData} />;
}
