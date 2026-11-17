import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function TeamSection(data: any) {
    return data.data.length === 0 ? null : (
        <section id="team" className="bg-muted/30 py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Our Team</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">The People Behind Your Care</h2>
                </div>

                <div className="flex flex-wrap justify-center gap-10">
                    {data.data.map((member: any) => (
                        <div key={member.id} className="group flex flex-col items-center text-center">
                            <div className="relative mb-4">
                                <div className="absolute -inset-1 rounded-full bg-primary/20 blur-sm transition-all group-hover:bg-primary/30" />
                                <img
                                    src={getMediaUrl(member.image_converted, member.image, 'small')}
                                    alt={member.name}
                                    className="relative h-28 w-28 rounded-full object-cover ring-3 ring-card shadow-md md:h-36 md:w-36"
                                />
                            </div>
                            <h3 className="text-lg font-bold">{member.name}</h3>
                            <p className="text-sm text-primary">{member.designation}</p>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
