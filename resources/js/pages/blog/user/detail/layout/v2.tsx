// Blog Detail Layout v2 — Full-width centered content (no sidebar)
import { Container } from '@/components/ui/layout/container';
import { type DetailLayoutProps } from '../types';

export default function DetailLayoutV2({ blog, comments, ContentComponent, CommentsComponent, showComments }: DetailLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl">
                    <ContentComponent blog={blog} />
                    {showComments && <CommentsComponent comments={comments} blogId={blog.id} />}
                </div>
            </Container>
        </section>
    );
}
