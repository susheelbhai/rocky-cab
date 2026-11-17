export interface BlogDetailData {
    id: number;
    title: string;
    display_img?: string;
    short_description: string;
    long_description1: string;
    long_description2: string;
    long_description3: string;
    highlighted_text1?: string;
    highlighted_text2?: string;
    author?: string;
    category?: string;
    created_date?: string;
    ad_url?: string;
    ad_img?: string;
    related_blogs?: RelatedBlog[];
}

export interface RelatedBlog {
    id: number;
    title: string;
    slug: string;
    display_img?: string;
}

export interface BlogComment {
    id: number;
    message: string;
    created_date: string;
    user: {
        name: string;
    } | null;
}
