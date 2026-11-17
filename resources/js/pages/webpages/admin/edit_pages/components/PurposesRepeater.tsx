import { Plus, Trash2 } from 'lucide-react';
import { type DpdpPurpose } from './types';

interface PurposesRepeaterProps {
    purposes: DpdpPurpose[];
    onChange: (purposes: DpdpPurpose[]) => void;
}

export default function PurposesRepeater({ purposes, onChange }: PurposesRepeaterProps) {
    const addItem = () => {
        onChange([
            ...purposes,
            { key: '', title: '', description: '', required: false },
        ]);
    };

    const removeItem = (index: number) => {
        onChange(purposes.filter((_, i) => i !== index));
    };

    const updateItem = (index: number, field: keyof DpdpPurpose, value: string | boolean) => {
        const updated = [...purposes];
        updated[index] = { ...updated[index], [field]: value };
        onChange(updated);
    };

    return (
        <div className="col-span-12 space-y-3">
            <label className="text-sm font-medium text-foreground">Consent purposes</label>

            {purposes.map((item, index) => (
                <div key={index} className="space-y-3 rounded-div border border-border bg-card p-4">
                    <div className="flex flex-col gap-3 md:flex-row">
                        <input
                            type="text"
                            value={item.key}
                            onChange={(e) => updateItem(index, 'key', e.target.value)}
                            placeholder="Key (e.g. analytics)"
                            className="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                        <input
                            type="text"
                            value={item.title}
                            onChange={(e) => updateItem(index, 'title', e.target.value)}
                            placeholder="Title"
                            className="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                        <label className="inline-flex cursor-pointer items-center gap-2 text-sm text-foreground">
                            <input
                                type="checkbox"
                                checked={item.required}
                                onChange={(e) => updateItem(index, 'required', e.target.checked)}
                                className="h-4 w-4 cursor-pointer accent-primary"
                            />
                            Required
                        </label>
                        <button
                            type="button"
                            onClick={() => removeItem(index)}
                            className="cursor-pointer rounded-button bg-destructive/10 p-2 text-destructive transition hover:bg-destructive/20"
                            aria-label="Remove purpose"
                        >
                            <Trash2 className="h-4 w-4" />
                        </button>
                    </div>
                    <textarea
                        value={item.description}
                        onChange={(e) => updateItem(index, 'description', e.target.value)}
                        placeholder="Description shown to visitors"
                        rows={2}
                        className="w-full rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"
                    />
                </div>
            ))}

            <button
                type="button"
                onClick={addItem}
                className="inline-flex cursor-pointer items-center gap-2 rounded-button border border-dashed border-primary/50 px-4 py-2 text-sm font-medium text-primary transition hover:border-primary hover:bg-primary/5"
            >
                <Plus className="h-4 w-4" />
                Add purpose
            </button>
        </div>
    );
}
