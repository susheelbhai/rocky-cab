import InputError from '@/components/form/input/input-error';
import { Input } from '@/components/form/input/input';
import { Label } from '@/components/form/input/label';
import type { InputDivProps } from '../container/input-types';
import { InputWrapper } from '../container/input-wrapper';
import HelpTooltip from './input-help-tool';

/**
 * If the value is a full <i ...> tag, return just the class attribute value.
 * Otherwise return the value unchanged. No prefix normalization — the user is
 * responsible for supplying a complete Font Awesome class.
 */
function extractIconClass(value: string): string {
    const match = value.match(/<i[^>]*class\s*=\s*["']([^"']*)["'][^>]*>/i);
    return match ? match[1].trim() : value;
}

export default function InputIcon({ label, name = '', required, help, inputDivData, readOnly, className, ...props }: InputDivProps) {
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
                <Input
                    id={name}
                    type="text"
                    value={value}
                    onChange={(e) => setData(name, extractIconClass(e.target.value))}
                    readOnly={readOnly}
                    placeholder='e.g. fa-solid fa-trophy or paste <i class="fa-solid fa-trophy"></i>'
                    className={inputClassName}
                    {...props}
                />
                <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-div border border-input-border bg-input-bg text-primary" title="Icon preview">
                    {value.trim() !== '' ? <i className={value} aria-hidden="true" /> : <span className="text-xs text-muted-foreground">—</span>}
                </div>
            </div>
            <InputError message={errors?.[name]?.[0]} />
        </InputWrapper>
    );
}
