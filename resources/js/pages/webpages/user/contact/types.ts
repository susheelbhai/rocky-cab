import type { SharedData } from '@/types';

export interface AppData {
    phone: string;
    email: string;
    address: string;
    whatsapp?: string;
    working_hours?: string | null;
    debug: boolean;
}

export interface ContactData {
    working_hour: string;
    map_embad_url: string;
}

export interface ContactPageProps extends SharedData {
    appData: AppData;
    data: ContactData;
    contactSections: Record<string, string>;
}
