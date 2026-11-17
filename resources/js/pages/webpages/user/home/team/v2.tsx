import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function TeamSection(data: any) {
    return data.data.length === 0 ? null : (
        <section id="team" className="bg-background py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-12 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Our Team</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-4xl">Meet Our Experts</h2>
                </div>

                <div className="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    {data.data.map((member: any) => (
                        <div key={member.id} className="group overflow-hidden rounded-div ring-1 ring-border transition-all hover:shadow-lg hover:ring-primary/30">
                            <div className="relative h-56 overflow-hidden bg-primary/5">
                                <img
                                    src={getMediaUrl(member.image_converted, member.image, 'small')}
                                    alt={member.name}
                                    className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                            </div>
                            <div className="p-4 text-center">
                                <h3 className="text-base font-bold">{member.name}</h3>
                                <p className="mt-1 text-sm text-primary">{member.designation}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}
