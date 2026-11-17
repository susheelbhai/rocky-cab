export interface PricingOrderDetail {
    id: number;
    name: string;
    email: string;
    phone: string;
    company: string | null;
    address: string | null;
    city: string | null;
    state: string | null;
    pin_code: string | null;
    notes: string | null;
    category_title: string | null;
    sub_category_title: string | null;
    plan_title: string;
    price: string;
    status: string;
    created_date_time: string;
    statuses: string[];
}
