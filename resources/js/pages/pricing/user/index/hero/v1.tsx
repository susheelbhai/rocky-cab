// Pricing Hero v1 — Centered heading with label
export default function HeroV1() {
    return (
        <section className="bg-background2 py-16 text-center">
            <div className="mx-auto max-w-3xl px-4">
                <span className="inline-block rounded-button bg-muted px-4 py-1 text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                    Transparent Pricing
                </span>
                <h1 className="mt-4 text-4xl font-bold text-foreground md:text-5xl">Simple, Honest Pricing</h1>
                <div className="mt-3 text-muted-foreground">Choose the plan that fits your needs. No hidden fees, no surprises.</div>
            </div>
        </section>
    );
}
