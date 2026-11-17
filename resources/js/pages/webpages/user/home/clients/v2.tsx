import { Container } from '@/components/ui/layout/container';

export default function ClientSection(data: any) {
    if (!data.data || data.data.length === 0) return null;

    return (
        <section className="bg-background py-14 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="mb-8 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Trusted By</span>
                    <h2 className="mt-2 text-2xl font-bold md:text-3xl">Our Partners</h2>
                </div>
                <div className="grid grid-cols-3 gap-6 md:grid-cols-5 lg:grid-cols-6">
                    {data.data.map((logo: any) => (
                        <a href={logo.url} target="_blank" key={logo.id} className="cursor-pointer flex items-center justify-center rounded-div border border-border bg-card p-4 transition hover:shadow-md">
                            <img src={logo.logo} alt={logo.name} className="h-10 w-auto object-contain" />
                        </a>
                    ))}
                </div>
            </Container>
        </section>
    );
}
