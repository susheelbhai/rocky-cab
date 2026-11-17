import { Container } from '@/components/ui/layout/container';

export default function ClientSection(data: any) {
    if (!data.data || data.data.length === 0) return null;

    return (
        <section className="bg-muted/30 py-10 md:py-14">
            <Container className="px-6 md:px-4">
                <p className="mb-6 text-center text-xs font-bold uppercase tracking-widest text-muted-foreground">Brands We Work With</p>
                <div className="flex flex-wrap items-center justify-center gap-8 md:gap-12">
                    {data.data.map((logo: any) => (
                        <a href={logo.url} target="_blank" key={logo.id} className="cursor-pointer opacity-60 transition hover:opacity-100">
                            <img src={logo.logo} alt={logo.name} className="h-8 w-auto object-contain grayscale transition hover:grayscale-0 md:h-10" />
                        </a>
                    ))}
                </div>
            </Container>
        </section>
    );
}
