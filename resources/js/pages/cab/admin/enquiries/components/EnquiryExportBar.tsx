import { Download } from 'lucide-react';
import { useState } from 'react';
import { InputDiv } from '@/components/form/container/input-div';

export default function EnquiryExportBar() {
    const [dates, setDates] = useState<Record<string, string>>({ date_from: '', date_to: '' });

    const inputDivData = {
        data: dates as Record<string, unknown>,
        setData: (key: string, value: unknown) => setDates((current) => ({ ...current, [key]: String(value ?? '') })),
        errors: {} as Record<string, string[]>,
    };

    const handleExport = () => {
        const params = new URLSearchParams();
        if (dates.date_from) params.append('date_from', dates.date_from);
        if (dates.date_to) params.append('date_to', dates.date_to);
        window.open(route('admin.cab.enquiries.export') + '?' + params.toString(), '_blank');
    };

    return (
        <div className="mt-4 flex flex-wrap items-end gap-4">
            <InputDiv type="date" label="From" name="date_from" inputDivData={inputDivData} />
            <InputDiv type="date" label="To" name="date_to" inputDivData={inputDivData} />
            <button
                type="button"
                onClick={handleExport}
                className="inline-flex cursor-pointer items-center gap-2 rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
            >
                <Download className="h-4 w-4" />
                Export
            </button>
        </div>
    );
}
