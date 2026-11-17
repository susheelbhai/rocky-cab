import { QRCodeSVG } from 'qrcode.react';

interface Props {
    value: string;
    label: string;
    size?: number;
}

export default function AppDownloadQr({ value, label, size = 176 }: Props) {
    return (
        <div className="flex flex-col items-center gap-3">
            <div className="rounded-div border border-border bg-white p-3">
                <QRCodeSVG value={value} size={size} level="M" />
            </div>
            <div className="text-sm font-medium text-muted-foreground">{label}</div>
        </div>
    );
}
