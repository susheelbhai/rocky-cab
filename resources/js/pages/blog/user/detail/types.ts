export type { BlogDetailData, BlogComment, RelatedBlog } from './components/types';

export interface BlogDetailPageProps {
    data: import('./components/types').BlogDetailData;
    comments: import('./components/types').BlogComment[];
    blogDetailSections: Record<string, string>;
}

export interface DetailLayoutProps {
    blog: import('./components/types').BlogDetailData;
    comments: import('./components/types').BlogComment[];
    ContentComponent: React.ComponentType<{ blog: import('./components/types').BlogDetailData }>;
    SidebarComponent: React.ComponentType<{ blog: import('./components/types').BlogDetailData }>;
    CommentsComponent: React.ComponentType<{ comments: import('./components/types').BlogComment[]; blogId: number }>;
    showSidebar: boolean;
    showComments: boolean;
}
