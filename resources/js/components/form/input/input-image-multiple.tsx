import React, { useEffect, useRef, useState } from "react";
import InputError from "@/components/form/input/input-error";
import { Label } from "@/components/form/input/label";
import type { InputDivProps } from "../container/input-types";
import { InputWrapper } from "../container/input-wrapper";

export default function InputMultiImage({
  label,
  name = '',
  inputDivData,
  required,
  className,
  widthMultiplier = 2,
  heightMultiplier = 0.5,
}: InputDivProps) {
  const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };
  const value =
    Array.isArray(data?.[name]) && data[name] ? data[name] : [];

  const [previews, setPreviews] = useState<string[]>([]);
  const [dragging, setDragging] = useState(false);
  const [lightboxUrl, setLightboxUrl] = useState<string | null>(null);
  const fileInputRef = useRef<HTMLInputElement>(null);
  const deletedIdsRef = useRef<number[]>([]);

  const width = 240 * widthMultiplier;
  const height = width * heightMultiplier;

  useEffect(() => {
    if (!Array.isArray(value)) {
      if (previews.length > 0) setPreviews([]);
      return;
    }

    const newUrls: string[] = [];
    const blobsToRevoke: string[] = [];

    value.forEach((item) => {
      if (typeof item === "string") newUrls.push(item);
      else if (item instanceof File) {
        const url = URL.createObjectURL(item);
        newUrls.push(url);
        blobsToRevoke.push(url);
      } else if (item && typeof item === "object" && "url" in item)
        newUrls.push(item.url);
    });

    if (
      previews.length !== newUrls.length ||
      !previews.every((u, i) => u === newUrls[i])
    ) {
      setPreviews(newUrls);
    }

    return () => blobsToRevoke.forEach(URL.revokeObjectURL);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [value]);

  const handleFiles = (files: FileList) => {
    const newFiles = Array.from(files);
    const updatedFiles = [...value, ...newFiles];
    setData(name, updatedFiles);
  };

  const handleDrop = (e: React.DragEvent<HTMLDivElement>) => {
    e.preventDefault();
    setDragging(false);
    if (e.dataTransfer.files?.length) handleFiles(e.dataTransfer.files);
  };

  const handleRemove = (index: number) => {
    const current = value || [];
    const removedItem = current[index];
    const updated = current.filter((_: unknown, i: number) => i !== index);
    setData(name, updated);

    if (previews[index]?.startsWith("blob:"))
      URL.revokeObjectURL(previews[index]);

    setPreviews(previews.filter((_, i) => i !== index));

    if (removedItem && typeof removedItem === "object" && "id" in removedItem) {
      if (!deletedIdsRef.current.includes(removedItem.id)) {
        deletedIdsRef.current.push(removedItem.id);
        setData(`deleted_${name}_ids`, [...deletedIdsRef.current]);
      }
    }
  };

  return (
    <InputWrapper className={className}>
      <Label htmlFor={name}>
        {label}
        {required && (
          <span className="text-red-500 font-bold text-xl">*</span>
        )}
      </Label>

      {/* Hidden file input */}
      <input
        ref={fileInputRef}
        id={name}
        type="file"
        accept="image/*"
        multiple
        onChange={(e) => {
          if (e.target.files) handleFiles(e.target.files);
        }}
        className="hidden"
      />

      {/* Upload Box */}
      <div
        onClick={() => fileInputRef.current?.click()}
        onDragOver={(e) => {
          e.preventDefault();
          setDragging(true);
        }}
        onDragLeave={() => setDragging(false)}
        onDrop={handleDrop}
        className={`relative cursor-pointer flex flex-col items-center overflow-hidden w-full
          rounded-div border-2 border-dashed transition-colors
          ${previews.length === 0 ? "justify-center" : ""}
          ${dragging ? "border-primary bg-primary/10" : previews.length > 0 ? "border-success bg-success/10" : "border-input-border bg-input-bg hover:bg-input-hover-bg"}`}
        style={{ minHeight: height }}
      >
        {previews.length > 0 ? (
          <div className="w-full px-3 py-2">
            <div
              className="grid gap-2 overflow-y-auto"
              style={{
                gridTemplateColumns: "repeat(auto-fill, minmax(80px, 1fr))",
                maxHeight: height - 40,
              }}
            >
              {previews.map((url, idx) => (
                <div
                  key={idx}
                  className="relative group rounded-div overflow-hidden border border-input-border aspect-square cursor-zoom-in"
                  onClick={(e) => { e.stopPropagation(); setLightboxUrl(url); }}
                >
                  <img
                    src={url}
                    alt={`Preview ${idx}`}
                    className="w-full h-full object-cover"
                  />
                  <button
                    onClick={(e) => { e.stopPropagation(); handleRemove(idx); }}
                    type="button"
                    className="cursor-pointer absolute top-0.5 right-0.5 bg-black/60 hover:bg-destructive text-white text-xs px-1.5 py-0.5 rounded-div opacity-0 group-hover:opacity-100 transition"
                  >
                    ✕
                  </button>
                </div>
              ))}
            </div>
            <p className="mt-2 text-xs text-muted-foreground text-center">
              Click or drag to add more
            </p>
          </div>
        ) : (
          <div className="px-4 text-center">
            <p className="text-sm font-medium text-muted-foreground">
              Click or drag to upload multiple images
            </p>
          </div>
        )}
      </div>

      <InputError message={errors?.[name]?.[0] || Object.keys(errors || {}).filter(k => k.startsWith(`${name}.`)).map(k => errors[k]?.[0]).find(Boolean)} />

      {/* Lightbox */}
      {lightboxUrl && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-black/70 cursor-zoom-out"
          onClick={() => setLightboxUrl(null)}
        >
          <img
            src={lightboxUrl}
            alt="Preview"
            className="max-h-[90vh] max-w-[90vw] object-contain rounded-div cursor-default"
            onClick={(e) => e.stopPropagation()}
          />
        </div>
      )}
    </InputWrapper>
  );
}
