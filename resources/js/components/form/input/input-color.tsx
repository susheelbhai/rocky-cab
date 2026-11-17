import InputError from '@/components/form/input/input-error';
import { Input } from '@/components/form/input/input';
import { Label } from '@/components/form/input/label';
import type { InputDivProps } from '../container/input-types';
import { InputWrapper } from '../container/input-wrapper';
import HelpTooltip from './input-help-tool';

/**
 * Normalize an arbitrary value into a `#rrggbb` string suitable for the native
 * color swatch. Accepts 3- or 6-digit hex (with or without leading `#`) and
 * expands the 3-digit form. Falls back to `#000000` when the value is not a
 * valid hex color — this fallback is only used to seed the swatch, the raw
 * text value is preserved untouched in the form data.
 */
function normalizeHex(value: string): string {
    if (typeof value !== 'string') {
        return '#000000';
    }

    const trimmed = value.trim();
    const match = trimmed.match(/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/);

    if (!match) {
        return '#000000';
    }

    let hex = match[1];

    if (hex.length === 3) {
        hex = hex
            .split('')
            .map((c) => c + c)
            .join('');
    }

    return `#${hex.toLowerCase()}`;
}

/** Ensure the stored value has exactly one leading '#'. Empty stays empty; a
 *  value consisting only of '#' collapses to a single '#'. */
function enforceSingleHash(value: string): string {
    if (typeof value !== 'string') return '';
    const stripped = value.replace(/#/g, '');
    if (stripped === '') {
        return value === '' ? '' : '#';
    }
    return '#' + stripped;
}

export default function InputColor({ label, name = '', required, help, inputDivData, readOnly, className, type: _type, ...props }: InputDivProps) {
    const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };

    const value: string = data[name] ?? '';

    const inputClassName =
        'bg-input-bg border-input-border text-input-text placeholder:text-input-placeholder hover:bg-input-hover-bg focus:bg-input-focused-bg focus:text-input-focused-text';

    return (
        <InputWrapper className={className}>
            <Label htmlFor={name}>
                {label}
                {required && <span className="text-red-500 font-bold text-xl">*</span>}
            </Label>
            {help && <HelpTooltip help={help} />}
            <div className="flex items-center gap-3">
                <input
                    type="color"
                    value={normalizeHex(value)}
                    onChange={(e) => setData(name, e.target.value)}
                    aria-label={`${label} color picker`}
                    className="h-9 w-12 shrink-0 cursor-pointer rounded-input border border-input-border bg-input-bg p-1"
                />
                <Input
                    id={name}
                    type="text"
                    value={value}
                    onChange={(e) => setData(name, enforceSingleHash(e.target.value))}
                    readOnly={readOnly}
                    placeholder="#rrggbb"
                    className={inputClassName}
                    {...props}
                />
            </div>
            <InputError message={errors?.[name]?.[0]} />
        </InputWrapper>
    );
}
