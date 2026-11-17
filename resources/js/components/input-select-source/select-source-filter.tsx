import axios from 'axios';
import { router } from '@inertiajs/react';
import { useCallback, useMemo } from 'react';
import AsyncSelect from 'react-select/async';
import type { InputSelectSourceConfig, InputSelectSourceOption } from './types';

type Option = InputSelectSourceOption;
type EndpointResult = { id: number | string; label: string };
type EndpointPayload = { results: EndpointResult[] };

const selectStyles = {
    menuPortal: (base: Record<string, unknown>) => ({ ...base, zIndex: 9999 }),
    control: (base: Record<string, unknown>) => ({
        ...base,
        minHeight: '36px',
        backgroundColor: 'var(--input-bg)',
        borderColor: 'var(--input-border)',
        color: 'var(--input-text)',
    }),
};

interface InputSelectSourceProps {
    source: InputSelectSourceConfig;
    indexRoute: string;
    paramName: string;
    placeholder?: string;
    preserveParams?: Record<string, string | number | undefined | null>;
    label?: string;
    className?: string;
}

function applyFilter(
    indexRoute: string,
    paramName: string,
    value: string,
    preserveParams: Record<string, string | number | undefined | null>,
): void {
    const params: Record<string, string | number> = {};

    Object.entries(preserveParams).forEach(([key, paramValue]) => {
        if (key === paramName) {
            return;
        }

        if (paramValue !== undefined && paramValue !== null && paramValue !== '') {
            params[key] = paramValue;
        }
    });

    if (value) {
        params[paramName] = value;
    }

    router.get(route(indexRoute), params, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

export default function InputSelectSource({
    source,
    indexRoute,
    paramName,
    placeholder = 'Search…',
    preserveParams = {},
    label,
    className,
}: InputSelectSourceProps) {
    const searchUrl = source.searchUrl?.trim() || '';
    const isAsync = searchUrl !== '';
    const options = source.options ?? [];
    const currentValue = String(source.value ?? '');
    const staticValues = useMemo(() => new Set(options.map((option) => option.value)), [options]);
    const scopeSelectValue = staticValues.has(currentValue) ? currentValue : '';

    const loadOptions = useCallback(
        async (inputValue: string): Promise<Option[]> => {
            const term = inputValue.trim();

            if (!searchUrl || term.length < 2) {
                return [];
            }

            const { data: payload } = await axios.get<EndpointPayload>(searchUrl, {
                params: { q: term },
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            return (payload.results || []).map((result) => ({
                value: String(result.id),
                label: String(result.label),
            }));
        },
        [searchUrl],
    );

    const asyncValue =
        source.selectedOption && !staticValues.has(String(source.selectedOption.value))
            ? source.selectedOption
            : currentValue && !staticValues.has(currentValue)
              ? { value: currentValue, label: currentValue }
              : null;

    if (!isAsync) {
        return (
            <div className={className}>
                {label && <label className="mb-1 block text-xs text-muted-foreground">{label}</label>}
                <select
                    value={currentValue}
                    onChange={(e) => applyFilter(indexRoute, paramName, e.target.value, preserveParams)}
                    className="w-full cursor-pointer rounded-div border border-border bg-input-bg px-3 py-1.5 text-sm text-input-text"
                >
                    {options.map((option) => (
                        <option key={option.value || 'all'} value={option.value}>
                            {option.label}
                        </option>
                    ))}
                </select>
            </div>
        );
    }

    return (
        <div className={`flex flex-wrap items-end gap-3 ${className ?? ''}`}>
            {options.length > 0 && (
                <div>
                    <label className="mb-1 block text-xs text-muted-foreground">Scope</label>
                    <select
                        value={scopeSelectValue}
                        onChange={(e) => applyFilter(indexRoute, paramName, e.target.value, preserveParams)}
                        className="cursor-pointer rounded-div border border-border bg-input-bg px-3 py-1.5 text-sm text-input-text"
                    >
                        {options.map((option) => (
                            <option key={option.value || 'all'} value={option.value}>
                                {option.label}
                            </option>
                        ))}
                    </select>
                </div>
            )}

            <div className="min-w-[220px] w-[240px]">
                <label className="mb-1 block text-xs text-muted-foreground">{label || 'Search'}</label>
                <AsyncSelect<Option, false>
                    instanceId={`input-select-source-${paramName}`}
                    cacheOptions={false}
                    defaultOptions={false}
                    loadOptions={loadOptions}
                    value={asyncValue}
                    onChange={(option) => applyFilter(indexRoute, paramName, option?.value ?? '', preserveParams)}
                    placeholder={placeholder}
                    isClearable
                    loadingMessage={() => 'Searching…'}
                    noOptionsMessage={({ inputValue }) =>
                        inputValue.trim().length < 2 ? 'Type at least 2 characters' : 'No results found'
                    }
                    className="react-select-container rounded-div border-2 border-input-border"
                    classNamePrefix="react-select"
                    menuPortalTarget={typeof document !== 'undefined' ? document.body : null}
                    styles={selectStyles}
                />
            </div>
        </div>
    );
}
