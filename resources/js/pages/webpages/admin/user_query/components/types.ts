export interface Status {
    id: number;
    name: string;
}

export interface UserQueryData {
    id: number;
    name: string;
    email: string;
    phone: string;
    subject: string;
    message: string;
    status_id: number;
    status: Status | null;
    created_date: string;
}
