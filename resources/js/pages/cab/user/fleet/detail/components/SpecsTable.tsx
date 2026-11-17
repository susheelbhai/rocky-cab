import { type SpecItem } from './types';

export default function SpecsTable({ specs }: { specs: SpecItem[] }) {
    if (specs.length === 0) {
        return null;
    }

    return (
        <div className="overflow-hidden rounded-div border border-border bg-card">
            <table className="w-full text-sm">
                <tbody>
                    {specs.map((spec) => (
                        <tr key={spec.label} className="border-t border-border first:border-t-0">
                            <td className="p-3 font-medium text-muted-foreground">{spec.label}</td>
                            <td className="p-3 text-foreground">{spec.value}</td>
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
}
