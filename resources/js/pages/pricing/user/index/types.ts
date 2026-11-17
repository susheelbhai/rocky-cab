export interface PricingCategory {
    id: number;
    title: string;
    slug: string;
    url: string;
}

export interface PricingSubCategory {
    id: number;
    title: string;
    slug: string;
    short_description: string | null;
    url: string;
    is_active: boolean;
}

export interface PricingPlan {
    id: number;
    title: string;
    description: string | null;
    old_price: string | null;
    price: string;
    price_suffix: string | null;
    is_popular: number;
    button_text: string;
    checkout_url: string;
    features: string[];
}

export interface PricingActive {
    category_slug: string | null;
    sub_slug: string | null;
    sub_title: string | null;
}

export interface PricingIndexPageProps {
    categories: PricingCategory[];
    subCategories: PricingSubCategory[];
    plans: PricingPlan[];
    active: PricingActive;
    pricingSections: Record<string, string>;
}
