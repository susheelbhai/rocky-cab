export type InputSelectSourceOption = {
    label: string;
    value: string;
};

export type InputSelectSourceConfig = {
    options?: InputSelectSourceOption[];
    searchUrl?: string | null;
    value?: string | null;
    selectedOption?: InputSelectSourceOption | null;
};
