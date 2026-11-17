import { useEffect, useRef, useState } from 'react';
import { Html5Qrcode } from 'html5-qrcode';
import { Camera, X } from 'lucide-react';
import InputError from '@/components/form/input/input-error';
import { Input } from '@/components/form/input/input';
import { Label } from '@/components/form/input/label';
import type { InputDivProps } from '../container/input-types';
import { InputWrapper } from '../container/input-wrapper';
import HelpTooltip from './input-help-tool';

export default function InputQr({
    label,
    name = '',
    required,
    help,
    inputDivData,
    readOnly,
    className,
    placeholder,
    autoSubmit,
    type: _type,
    ...props
}: InputDivProps) {
    const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };
    const inputRef = useRef<HTMLInputElement>(null);

    const [cameraOpen, setCameraOpen] = useState(false);
    const [cameraError, setCameraError] = useState<string | null>(null);
    const scannerRef = useRef<Html5Qrcode | null>(null);
    const containerId = useRef(`qr-input-${Math.random().toString(36).slice(2, 8)}`);

    useEffect(() => {
        if (!cameraOpen) {
            stopCamera();
            return;
        }
        const timeout = setTimeout(() => startCamera(), 300);
        return () => {
            clearTimeout(timeout);
            stopCamera();
        };
    }, [cameraOpen]);

    useEffect(() => {
        return () => {
            stopCamera();
        };
    }, []);

    async function startCamera() {
        if (scannerRef.current || !document.getElementById(containerId.current)) return;
        try {
            const scanner = new Html5Qrcode(containerId.current);
            scannerRef.current = scanner;
            await scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    setData(name, decodedText);
                    setCameraOpen(false);
                    if (autoSubmit) {
                        setTimeout(() => {
                            inputRef.current?.closest('form')?.requestSubmit();
                        }, 100);
                    }
                },
                () => {},
            );
            setCameraError(null);
        } catch {
            setCameraError('Camera access denied or not available.');
            setCameraOpen(false);
        }
    }

    async function stopCamera() {
        if (scannerRef.current) {
            try {
                await scannerRef.current.stop();
            } catch {}
            scannerRef.current = null;
        }
    }

    return (
        <InputWrapper className={className}>
            <Label htmlFor={name}>
                {label}
                {required && <span className="text-red-500 font-bold text-xl">*</span>}
            </Label>
            {help && <HelpTooltip help={help} />}
            <div className="relative">
                <Input
                    id={name}
                    ref={inputRef}
                    type="text"
                    value={data[name] ?? ''}
                    onChange={(e) => setData(name, e.target.value)}
                    readOnly={readOnly}
                    placeholder={placeholder}
                    className="peer bg-input-bg border-input-border text-input-text placeholder:text-input-placeholder hover:bg-input-hover-bg focus:bg-input-focused-bg focus:text-input-focused-text pr-14"
                    {...props}
                />
                <button
                    type="button"
                    onClick={() => setCameraOpen(true)}
                    className="absolute right-0 top-1/2 -translate-y-1/2 flex items-center cursor-pointer border-l border-border peer-focus-visible:border-secondary pl-3 pr-3 text-foreground hover:text-primary bg-muted/50 hover:bg-muted transition-colors h-full rounded-r-input"
                    title="Scan QR code"
                >
                    <Camera className="h-5 w-5" />
                </button>
            </div>
            {cameraError && <p className="text-sm text-destructive">{cameraError}</p>}
            <InputError message={errors?.[name]?.[0]} />

            {cameraOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/70">
                    <div className="relative w-full max-w-sm rounded-div bg-card p-4 shadow-lg">
                        <button
                            type="button"
                            onClick={() => setCameraOpen(false)}
                            className="absolute right-3 top-3 cursor-pointer text-muted-foreground hover:text-foreground z-10"
                            title="Close scanner"
                        >
                            <X className="h-5 w-5" />
                        </button>
                        <p className="mb-3 text-center text-sm font-medium text-foreground">
                            Point camera at QR code
                        </p>
                        <div
                            id={containerId.current}
                            className="min-h-[280px] overflow-hidden rounded-div bg-muted"
                        />
                    </div>
                </div>
            )}
        </InputWrapper>
    );
}
