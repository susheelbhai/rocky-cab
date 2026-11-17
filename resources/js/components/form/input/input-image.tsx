import React, { useRef, useState } from "react";
import InputError from "@/components/form/input/input-error";
import { Label } from "@/components/form/input/label";
import type { InputDivProps } from "../container/input-types";
import { InputWrapper } from "../container/input-wrapper";

export default function InputImage({
  label,
  name = '',
  inputDivData,
  required,
  className,
  widthMultiplier = 2,
  heightMultiplier = 1,
  fluid = false,
  maxFileSizeKb,
}: InputDivProps) {
  const { data, setData, setError, clearErrors, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };

  const [previewUrl, setPreviewUrl] = useState<string | null>(null);
  const [dragging, setDragging] = useState(false);
  const fileInputRef = useRef<HTMLInputElement>(null);

  const height = 288 * heightMultiplier; // Tailwind h-72 = 288px
  const width = height * widthMultiplier;
  const boxStyle = fluid
    ? { width: '100%', aspectRatio: String(widthMultiplier) }
    : { height, width, maxWidth: '100%' };

  const handleFile = (file: File) => {
    if (maxFileSizeKb && file.size > maxFileSizeKb * 1024) {
      setError?.(name, `The image must not be greater than ${maxFileSizeKb} kilobytes.`);
      return;
    }
    clearErrors?.(name);
    setData(name, file);
    setPreviewUrl(URL.createObjectURL(file));
  };

  const handleDrop = (e: React.DragEvent<HTMLDivElement>) => {
    e.preventDefault();
    setDragging(false);
    const file = e.dataTransfer.files?.[0];
    if (file) handleFile(file);
  };

  const value1 = typeof data?.[name] === "string" ? data[name] : "";

  return (
    <InputWrapper className={[fluid ? 'min-w-0 w-full' : '', className].filter(Boolean).join(' ')}>
      <Label htmlFor={name}>
        {label}
        {required && <span className="text-red-500 font-bold text-xl">*</span>}
      </Label>

      <div className="space-y-2">
        <input
          id={name}
          ref={fileInputRef}
          type="file"
          accept="image/*"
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
          className={`relative flex cursor-pointer items-center justify-center overflow-hidden rounded-div border-2 border-dashed bg-input-bg border-input-border hover:bg-input-hover-bg ${
            dragging
              ? "border-secondary bg-input-focused-bg"
              : ""
          }`}
          style={boxStyle}
        >
          {previewUrl ? (
            <img
              src={previewUrl}
              alt="Preview"
              className="h-full w-full object-contain"
            />
          ) : value1 ? (
            <img
              src={value1}
              alt="Uploaded"
              className="h-full w-full object-contain"
            />
          ) : (
            <div className="text-center text-input-placeholder">
              <span className="block text-sm font-medium">
                Drag & drop or click to upload
              </span>
              {maxFileSizeKb ? (
                <span className="mt-1 block text-xs">Maximum {Math.round(maxFileSizeKb / 1024)} MB</span>
              ) : null}
            </div>
          )}
        </div>
      </div>

      <InputError message={errors?.[name]?.[0]} />
    </InputWrapper>
  );
}
