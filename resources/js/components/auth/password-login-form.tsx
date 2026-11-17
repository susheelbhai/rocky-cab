import type { FormEventHandler } from 'react';

import { PasswordInput } from '@/components/form/input/password-input';
import { FormContainer } from '@/components/form/container/form-container';
import InputError from '@/components/form/input/input-error';
import TextLink from '@/components/ui/button/text-link';
import { Checkbox } from '@/components/form/input/checkbox';
import { Input } from '@/components/form/input/input';
import { Label } from '@/components/form/input/label';

interface PasswordLoginFormProps {
    submitUrl: string;
    canResetPassword: boolean;
    forgotPasswordRoute: string;
    identifierLabel?: string;
    identifierPlaceholder?: string;
    identifierInputType?: 'email' | 'text';
    identifierAutoComplete?: string;
    login: string;
    password: string;
    remember: boolean;
    processing: boolean;
    errors: Partial<Record<'login' | 'password', string>>;
    onLoginChange: (value: string) => void;
    onPasswordChange: (value: string) => void;
    onRememberChange: (value: boolean) => void;
    onSubmit: FormEventHandler;
    buttonLabel?: string;
    showButton?: boolean;
}

export function PasswordLoginForm({
    submitUrl,
    canResetPassword,
    forgotPasswordRoute,
    identifierLabel = 'Email or Phone',
    identifierPlaceholder = 'email@example.com or phone number',
    identifierInputType = 'text',
    identifierAutoComplete = 'username',
    login,
    password,
    remember,
    processing,
    errors,
    onLoginChange,
    onPasswordChange,
    onRememberChange,
    onSubmit,
    buttonLabel = 'Log in',
    showButton = true,
}: PasswordLoginFormProps) {
    void submitUrl;

    return (
        <FormContainer
            onSubmit={onSubmit}
            processing={processing}
            buttonLabel={buttonLabel}
            showButton={showButton}
            className="space-y-6"
        >
            <div className="grid gap-6">
                <div className="grid gap-2">
                    <Label htmlFor="login">{identifierLabel}</Label>
                    <Input
                        id="login"
                        name="login"
                        type={identifierInputType}
                        required
                        autoFocus
                        tabIndex={1}
                        autoComplete={identifierAutoComplete}
                        value={login}
                        onChange={(e) => onLoginChange(e.target.value)}
                        placeholder={identifierPlaceholder}
                    />
                    <InputError message={errors.login} />
                </div>

                <div className="grid gap-2">
                    <div className="flex items-center">
                        <Label htmlFor="password">Password</Label>
                        {canResetPassword && (
                            <TextLink
                                href={route(forgotPasswordRoute)}
                                className="ml-auto text-sm"
                                tabIndex={5}
                            >
                                Forgot password?
                            </TextLink>
                        )}
                    </div>
                    <PasswordInput
                        id="password"
                        required
                        tabIndex={2}
                        autoComplete="current-password"
                        value={password}
                        onChange={(e) => onPasswordChange(e.target.value)}
                        placeholder="Password"
                    />
                    <InputError message={errors.password} />
                </div>

                <div className="flex items-center space-x-3">
                    <Checkbox
                        id="remember"
                        name="remember"
                        checked={remember}
                        onClick={() => onRememberChange(!remember)}
                        tabIndex={3}
                    />
                    <Label htmlFor="remember">Remember me</Label>
                </div>
            </div>
        </FormContainer>
    );
}
