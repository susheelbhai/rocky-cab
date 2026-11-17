export type LoginMethod = 'password' | 'otp';

export interface LoginCredentialsSectionProps {
    submitUrl: string;
    otpSendUrl: string;
    otpVerifyUrl: string;
    otpEnabled: boolean;
    canResetPassword: boolean;
    forgotPasswordRoute: string;
    identifierLabel?: string;
    identifierPlaceholder?: string;
    identifierInputType?: 'email' | 'text';
    identifierAutoComplete?: string;
}
