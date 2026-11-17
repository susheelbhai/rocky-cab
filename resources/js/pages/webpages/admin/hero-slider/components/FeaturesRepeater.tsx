import { Plus, Trash2 } from 'lucide-react';
import { useFontAwesome } from '@/hooks/use-font-awesome';

interface FeatureItem {
    icon: string;
    label: string;
}

interface FeaturesRepeaterProps {
    features: FeatureItem[];
    onChange: (features: FeatureItem[]) => void;
}

export default function FeaturesRepeater({ features, onChange }: FeaturesRepeaterProps) {
    useFontAwesome();
    const addItem = () => {
        onChange([...features, { icon: '', label: '' }]);
    };

    const removeItem = (index: number) => {
        onChange(features.filter((_, i) => i !== index));
    };

    const updateItem = (index: number, field: keyof FeatureItem, value: string) => {
        const updated = [...features];
        updated[index] = { ...updated[index], [field]: value };
        onChange(updated);
    };

    return (
        <div className="col-span-12 space-y-3">
            <label className="text-sm font-medium text-foreground">Feature Highlights (optional)</label>

            {features.map((item, index) => (
                <div key={index} className="flex items-start gap-3 rounded-div border border-border bg-card p-3">
                    <div className="flex flex-1 gap-3">
                        <div className="flex flex-1 items-center gap-2">
                            {item.icon && <i className={`${item.icon} text-lg text-primary`} />}
                            <input
                                type="text"
                                value={item.icon}
                                onChange={(e) => updateItem(index, 'icon', e.target.value)}
                                placeholder="Icon class (e.g. fas fa-star)"
                                className="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"
                            />
                        </div>
                        <input
                            type="text"
                            value={item.label}
                            onChange={(e) => updateItem(index, 'label', e.target.value)}
                            placeholder="Label (e.g. Expert Team)"
                            className="flex-1 rounded-button border border-input bg-input-bg px-3 py-2 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-1 focus:ring-primary"
                        />
                    </div>
                    <button
                        type="button"
                        onClick={() => removeItem(index)}
                        className="cursor-pointer rounded-button bg-destructive/10 p-2 text-destructive transition hover:bg-destructive/20"
                        aria-label="Remove feature"
                    >
                        <Trash2 className="h-4 w-4" />
                    </button>
                </div>
            ))}

            <button
                type="button"
                onClick={addItem}
                className="inline-flex cursor-pointer items-center gap-2 rounded-button border border-dashed border-primary/50 px-4 py-2 text-sm font-medium text-primary transition hover:border-primary hover:bg-primary/5"
            >
                <Plus className="h-4 w-4" />
                Add Feature
            </button>
        </div>
    );
}
