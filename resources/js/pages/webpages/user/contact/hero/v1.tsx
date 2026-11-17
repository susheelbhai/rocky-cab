// Contact Hero v1 — Centered heading with badge
export default function HeroV1() {
    return (
        <div className="mb-10 text-center">
            <span className="inline-flex items-center rounded-full bg-muted px-3 py-1 text-xs font-medium tracking-wide text-muted-foreground uppercase">
                Get in touch
            </span>
            <h1 className="mt-4 text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                We&apos;d love to hear from you
            </h1>
            <p className="mx-auto mt-3 max-w-2xl text-sm text-muted-foreground sm:text-base">
                Have a question, suggestion, or need support? Send us a message and we&apos;ll get back to you as soon as possible.
            </p>
        </div>
    );
}
