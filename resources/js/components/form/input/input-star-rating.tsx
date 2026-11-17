import { useState } from 'react';
import { Star } from 'lucide-react';
import InputError from '@/components/form/input/input-error';
import { Label } from '@/components/form/input/label';
import type { InputDivProps } from '../container/input-types';
import { InputWrapper } from '../container/input-wrapper';
import { cn } from '@/lib/utils';

export default function InputStarRating({
    label,
    name = '',
    inputDivData,
    required,
    className,
}: InputDivProps) {
    const { data, setData, errors } = inputDivData || { data: {}, setData: () => {}, errors: {} };
    const value = Number(data?.[name]) || 0;
    const [hovered, setHovered] = useState(0);

    const displayRating = hovered || value;

    return (
        <InputWrapper className={className}>
            <Label htmlFor={name}>
                {label}
                {required && <span className="text-red-500 font-bold text-xl">*</span>}
            </Label>

            <div className="flex gap-1">
                {[1, 2, 3, 4, 5].map((star) => (
                    <button
                        key={star}
                        type="button"
                        onClick={() => setData(name, star)}
                        onMouseEnter={() => setHovered(star)}
                        onMouseLeave={() => setHovered(0)}
                        className="cursor-pointer focus:outline-none transition-transform hover:scale-110"
                    >
                        <Star
                            className={cn(
                                'h-7 w-7 transition-colors',
                                star <= displayRating
                                    ? 'fill-yellow-400 text-yellow-400'
                                    : 'text-muted-foreground/50 hover:text-yellow-200',
                            )}
                        />
                    </button>
                ))}
            </div>

            <InputError message={errors?.[name]?.[0]} />
        </InputWrapper>
    );
}
