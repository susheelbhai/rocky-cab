export type DpdpPurpose = {
    key: string;
    title: string;
    description: string;
    required: boolean;
};

export type DpdpConsentForm = {
    is_active: number;
    title: string;
    description: string;
    data_fiduciary_name: string;
    grievance_email: string;
    accept_label: string;
    reject_label: string;
    manage_label: string;
    save_label: string;
    privacy_url: string;
    cookie_expiry_days: number;
    purposes: DpdpPurpose[];
};
