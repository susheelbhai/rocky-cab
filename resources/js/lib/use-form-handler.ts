import { useForm, router } from "@inertiajs/react";
import { useState } from "react";

/**
 * Smart FormData builder
 */
function appendValue(fd: FormData, key: string, value: unknown) {
    if (value instanceof File) {
        fd.append(key, value);
        return;
    }

    if (Array.isArray(value)) {
        if (value.length === 0) {
            // Send empty array indicator for deleted items tracking
            if (key.startsWith('deleted_')) {
                return;
            }
        }
        value.forEach((item, index) => {
            if (item instanceof File) {
                fd.append(`${key}[]`, item);
            } else if (typeof item === 'number' || typeof item === 'string' || typeof item === 'boolean') {
                fd.append(`${key}[]`, String(item));
            } else if (typeof item === 'object' && item !== null) {
                // Nested rows (e.g. bom_items[0][raw_material_id]) so Laravel receives arrays, not JSON strings.
                Object.entries(item as Record<string, unknown>).forEach(([childKey, childValue]) => {
                    appendValue(fd, `${key}[${index}][${childKey}]`, childValue);
                });
            }
        });
        return;
    }

    if (value instanceof Date) {
        fd.append(key, value.toISOString());
        return;
    }

    if (typeof value === "object" && value !== null) {
        // Associative maps (e.g. bom_racks[raw_material_id] = rack_id) — nest keys for Laravel.
        // Avoid JSON.stringify so PHP receives a real array, not a string.
        Object.entries(value as Record<string, unknown>).forEach(([childKey, childValue]) => {
            appendValue(fd, `${key}[${childKey}]`, childValue);
        });
        return;
    }

    if (value !== undefined && value !== null) {
        fd.append(key, String(value));
    }
}

export function useFormHandler<T extends Record<string, unknown>>(options: {
    url: string;
    initialValues: T;
    method?: "POST" | "PUT" | "PATCH" | "DELETE";
    onlyDirty?: boolean;
    extraData?: Record<string, unknown>;
    onSuccess?: () => void;
    onError?: (errors: Record<string, string[]>) => void;
}) {
    const [isSubmitting, setIsSubmitting] = useState(false);
    
    const {
        data,
        setData,
        errors,
        setError,
        clearErrors,
        processing,
        reset,
    } = useForm<T>(options.initialValues);

    const submit = (e: React.FormEvent) => {
        e.preventDefault();
        setIsSubmitting(true);

        const method = options.method || "POST";

        const merged = { ...data, ...(options.extraData || {}) };
        const fd = new FormData();

        Object.entries(merged).forEach(([key, value]) => {
            if (options.onlyDirty && value === (options.initialValues as Record<string, unknown>)[key]) return;
            // Existing image URLs / empty strings must not be posted as profile_pic —
            // Laravel then sees a non-file and skips the media update.
            if (key === 'profile_pic' && !(value instanceof File) && !(value instanceof Blob)) {
                return;
            }
            appendValue(fd, key, value);
        });

        if (method !== "POST") fd.append("_method", method);

        clearErrors();

        router.post(options.url, fd, {
            forceFormData: true,
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                setIsSubmitting(false);
                if (options.onSuccess) options.onSuccess();
                reset();
            },
            onError: (err) => {
                setIsSubmitting(false);
                console.error('[FormHandler] Validation errors:', err);
                setError(err as Record<string, string[]>);
                if (options.onError) options.onError(err as Record<string, string[]>);
            },
        });
    };

    // Return the more reliable isSubmitting state along with processing
    const submitting = isSubmitting || processing;

    return {
        submit,
        data,
        setData,
        errors,
        processing: submitting,
        reset,
        inputDivData: {
            data,
            setData,
            setError: (key: string, message: string) => {
                setError(key as never, message);
            },
            clearErrors: (key?: string) => {
                if (key) {
                    clearErrors(key as never);
                    return;
                }
                clearErrors();
            },
            errors: Object.fromEntries(
                Object.entries(errors).map(([k, v]) => [
                    k,
                    Array.isArray(v) ? v : v ? [v] : [],
                ])
            ) as Record<string, string[]>,
        },
    };
}
