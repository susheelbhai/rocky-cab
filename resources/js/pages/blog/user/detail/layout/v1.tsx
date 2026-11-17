// Blog Detail Layout v1 — Content + Sidebar right (2/3 + 1/3 grid)
import { Container } from '@/components/ui/layout/container';
import { type DetailLayoutProps } from '../types';

export default function DetailLayoutV1({ blog, comments, ContentComponent, SidebarComponent, CommentsComponent, showSidebar, showComments }: DetailLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className={showSidebar ? 'grid gap-10 md:grid-cols-3' : ''}>
                    <div className={showSidebar ? 'md:col-span-2' : ''}>
                        <ContentComponent blog={blog} />
                        {showComments && <CommentsComponent comments={comments} blogId={blog.id} />}
                    </div>
                    {showSidebar && <SidebarComponent blog={blog} />}
                </div>
            </Container>
        </section>
    );
}
