// About Story v3 — Magazine style with timeline border
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData } from '../types';

interface Props {
    data: AboutPageData;
}

export default function StoryV3({ data }: Props) {
    return (
        <section className="py-16 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl">
                    <div className="relative border-l-4 border-primary pl-6 md:pl-12">
                        <div className="absolute -left-[0.6rem] top-0 h-4 w-4 rounded-full bg-primary" />
                        <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                            <div dangerouslySetInnerHTML={{ __html: data.para1 }} />
                        </div>
                    </div>

                    <div className="mt-10 rounded-div bg-muted/60 p-6 md:p-10">
                        <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                            <div dangerouslySetInnerHTML={{ __html: data.para2 }} />
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}
