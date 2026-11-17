import React, { useEffect, useRef, useState } from "react";
import InputError from "@/components/form/input/input-error";
import { Label } from "@/components/form/input/label";
import type { InputDivProps } from "../container/input-types";
import { InputWrapper } from "../container/input-wrapper";


export default function InputFile({
    label,
    name,
    inputDivData,
    required,
    className,
}: InputDivProps) {
    const data = inputDivData?.data ?? {};
    const errors = inputDivData?.errors ?? {};
    const setData = inputDivData?.setData;

    const [fileName, setFileName] = useState<string | null>(null);
    const [dragging, setDragging] = useState(false);
    const fileInputRef = useRef<HTMLInputElement>(null);

    const handleFile = (file: File) => {
        if (name && setData) {
            setData(name, file);
        }
        setFileName(file.name);
    };

    const handleDrop = (e: React.DragEvent<HTMLDivElement>) => {
        e.preventDefault();
        setDragging(false);
        const file = e.dataTransfer.files?.[0];
        if (file) handleFile(file);
    };

    const value1 =
        name && typeof data?.[name] === 'string' ? (data[name] as string) : '';

    // Clear local state when form resets (data[name] becomes empty)
    useEffect(() => {
        if (name && !data?.[name] && fileName) {
            setFileName(null);
            if (fileInputRef.current) {
                fileInputRef.current.value = '';
            }
        }
    }, [data?.[name]]);

    const displayName = fileName ?? (value1 || null);
    const hasFile = Boolean(displayName);

    return (
        <InputWrapper className={className}>
            <Label htmlFor={name}>
                {label}
                {required && (
                    <span className="text-xl font-bold text-destructive">*</span>
                )}
            </Label>

            <div className="space-y-2">
                <input
                    ref={fileInputRef}
                    type="file"
                    onChange={(e) => {
                        const file = e.target.files?.[0];
                        if (file) handleFile(file);
                    }}
                    className="hidden"
                />

                <div
                    onClick={() => fileInputRef.current?.click()}
                    onDragOver={(e) => {
                        e.preventDefault();
                        setDragging(true);
                    }}
                    onDragLeave={() => setDragging(false)}
                    onDrop={handleDrop}
                    className={`relative flex h-32 w-full cursor-pointer items-center justify-center overflow-hidden rounded-custom-box border-2 border-dashed transition-colors ${
                        dragging
                            ? 'border-primary bg-primary/10'
                            : hasFile
                              ? 'border-success bg-success/10'
                              : 'border-border bg-muted'
                    }`}
                >
                    <div className="px-4 text-center">
                        {hasFile ? (
                            <>
                                <p className="text-sm font-bold text-foreground">
                                    File is selected
                                </p>
                                <p className="mt-1 truncate text-sm text-muted-foreground">
                                    {displayName}
                                </p>
                            </>
                        ) : (
                            <p className="text-sm font-medium text-muted-foreground">
                                Drag & drop or click to upload
                            </p>
                        )}
                    </div>
                </div>
            </div>

            <InputError message={name ? errors[name]?.[0] : ''} />
        </InputWrapper>
    );
}

