type ChecklistCardProps = {
    title: string;
    items: string[];
};

export default function ChecklistCard({ title, items }: ChecklistCardProps) {
    if (items.length === 0) {
        return null;
    }

    return (
        <div className="rounded-div border border-border bg-card p-5">
            <h3 className="mb-3 text-lg font-bold text-card-foreground">{title}</h3>
            <ul className="list-disc space-y-1 pl-5 text-sm text-muted-foreground">
                {items.map((item) => (
                    <li key={item}>{item}</li>
                ))}
            </ul>
        </div>
    );
}
