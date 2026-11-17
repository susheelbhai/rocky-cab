// Service Hero v3 — Bold text only (no image)
import { Container } from '@/components/ui/layout/container';

export default function HeroV3() {
    return (
        <section className="py-20 md:py-32">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-4xl">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Services</span>
                    <h1 className="mt-4 text-5xl font-black leading-[1.05] tracking-tight md:text-7xl">
                        Here&apos;s how we
                        <span className="block text-primary">help you grow.</span>
                    </h1>
                </div>
            </Container>
        </section>
    );
}
