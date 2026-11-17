import { type Paginator } from '@/components/pagination/types';
import { type CardData } from '@/components/cards/types';

export type { CardData } from '@/components/cards/types';

export interface BlogIndexPageProps {
    data: Paginator<CardData>;
    bannerImage?: string;
    subtitle?: string;
    paginationType?: 'classic' | 'infinite' | 'load_more';
    blogSections: Record<string, string>;
}

export interface CardComponentProps {
    item: CardData;
    href: string;
    index: number;
}

export type CardComponent = React.ComponentType<CardComponentProps>;

export interface LayoutProps {
    data: Paginator<CardData>;
    paginationType: 'classic' | 'infinite' | 'load_more';
    CardComponent: CardComponent;
}
