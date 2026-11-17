import { usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/user/app-layout';
import HeroSection from './hero';
import ContentSection from './content';
import SidebarSection from './sidebar';
import CommentsSection from './comments';
import LayoutSection from './layout';
import { type BlogDetailData, type BlogComment } from './components/types';

interface PageProps {
    data: BlogDetailData;
    comments: BlogComment[];
    blogDetailSections: Record<string, string>;
}

export default function BlogDetail() {
    const { data: blog, comments, blogDetailSections } = usePage().props as unknown as PageProps;
    const sections = blogDetailSections ?? {};

    return (
        <AppLayout title={blog.title}>
            <div className="bg-background text-foreground">
                {sections.hero && <HeroSection blog={blog} />}
                {sections.layout && (
                    <LayoutSection
                        blog={blog}
                        comments={comments}
                        ContentComponent={ContentSection}
                        SidebarComponent={SidebarSection}
                        CommentsComponent={CommentsSection}
                        showSidebar={!!sections.sidebar}
                        showComments={!!sections.comments}
                    />
                )}
            </div>
        </AppLayout>
    );
}
