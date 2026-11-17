// About Story v2 — Timeline cards with colored borders
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData } from '../types';

interface Props {
    data: AboutPageData;
}

export default function StoryV2({ data }: Props) {
    return (
        <section className="relative py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-4xl">
                    <div className="mb-8 text-center">
                        <span className="text-sm font-semibold uppercase tracking-wider text-primary">
                            Who We Are
                        </span>
                        <h2 className="mt-3 text-3xl font-bold md:text-4xl">
                            Our Story
                        </h2>
                    </div>

                    <div className="grid gap-8 md:grid-cols-2">
                        <div className="relative rounded-div border-l-4 border-primary bg-card p-6 shadow-sm ring-1 ring-border md:p-8">
                            <div className="absolute -left-3 top-6 h-5 w-5 rounded-full border-4 border-primary bg-background" />
                            <div className="prose prose-sm max-w-none text-muted-foreground md:prose-base prose-p:mb-3">
                                <div dangerouslySetInnerHTML={{ __html: data.para1 }} />
                            </div>
                        </div>

                        <div className="relative rounded-div border-l-4 border-accent bg-card p-6 shadow-sm ring-1 ring-border md:p-8">
                            <div className="absolute -left-3 top-6 h-5 w-5 rounded-full border-4 border-accent bg-background" />
                            <div className="prose prose-sm max-w-none text-muted-foreground md:prose-base prose-p:mb-3">
                                <div dangerouslySetInnerHTML={{ __html: data.para2 }} />
                            </div>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
