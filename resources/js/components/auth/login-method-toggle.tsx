import { cn } from '@/lib/utils';

import type { LoginMethod } from './types';

interface LoginMethodToggleProps {
    method: LoginMethod;
    onChange: (method: LoginMethod) => void;
    otpAvailable: boolean;
}

export function LoginMethodToggle({ method, onChange, otpAvailable }: LoginMethodToggleProps) {
    if (!otpAvailable) {
        return null;
    }

    return (
        <div className="mb-6 grid grid-cols-2 gap-2 rounded-div border border-border p-1">
            <button
                type="button"
                onClick={() => onChange('password')}
                className={cn(
                    'cursor-pointer rounded-button px-3 py-2 text-sm font-medium transition-colors',
                    method === 'password'
                        ? 'bg-primary text-primary-foreground'
                        : 'text-muted-foreground hover:text-foreground',
                )}
            >
                Password
            </button>
            <button
                type="button"
                onClick={() => onChange('otp')}
                className={cn(
                    'cursor-pointer rounded-button px-3 py-2 text-sm font-medium transition-colors',
                    method === 'otp'
                        ? 'bg-primary text-primary-foreground'
                        : 'text-muted-foreground hover:text-foreground',
                )}
            >
                Login with OTP
            </button>
        </div>
    );
}
