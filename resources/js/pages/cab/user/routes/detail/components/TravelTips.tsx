export default function TravelTips({ tips }: { tips: string | null }) {
    if (!tips) {
        return null;
    }

    return (
        <div className="mt-10 rounded-div border border-border bg-card p-6">
            <h2 className="text-xl font-bold">Travel Tips</h2>
            <p className="mt-3 whitespace-pre-line text-sm text-muted-foreground">{tips}</p>
        </div>
    );
}
