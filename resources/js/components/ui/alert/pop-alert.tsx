import Swal from 'sweetalert2';

/**
 * Pop Alert — A thin abstraction over SweetAlert2.
 *
 * Usage:
 *   import { popAlert } from '@/components/ui/alert/pop-alert';
 *
 *   const confirmed = await popAlert.confirm({ title: 'Delete?', text: 'Cannot be undone.' });
 *   if (confirmed) { ... }
 *
 * To swap the underlying provider in the future, replace the internals of this file.
 */

function getCSSVariable(name: string): string {
    return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
}

interface ConfirmOptions {
    title: string;
    text?: string;
    icon?: 'warning' | 'info' | 'question';
    confirmButtonText?: string;
    cancelButtonText?: string;
    /** Use 'destructive' for dangerous/irreversible actions */
    variant?: 'default' | 'destructive';
}

interface AlertOptions {
    title: string;
    text?: string;
}

interface SelectAccountOptions {
    title: string;
    text?: string;
    /** Accounts to choose from. When empty, a plain confirm is shown instead. */
    accounts: { id: number; account_name: string }[];
    confirmButtonText?: string;
    cancelButtonText?: string;
}

type SelectAccountResult = { confirmed: boolean; bankAccountId: number | null };

async function confirm(options: ConfirmOptions): Promise<boolean> {
    const {
        title,
        text,
        icon = 'warning',
        confirmButtonText = 'Yes, proceed',
        cancelButtonText = 'Cancel',
        variant = 'default',
    } = options;

    const confirmColor =
        variant === 'destructive'
            ? getCSSVariable('--destructive') || '#dc2626'
            : getCSSVariable('--primary') || '#2563eb';

    const cancelColor = getCSSVariable('--muted-foreground') || '#64748b';

    const result = await Swal.fire({
        title,
        text,
        icon,
        showCancelButton: true,
        confirmButtonColor: confirmColor,
        cancelButtonColor: cancelColor,
        confirmButtonText,
        cancelButtonText,
    });

    return result.isConfirmed;
}

async function success(options: AlertOptions): Promise<void> {
    await Swal.fire({
        title: options.title,
        text: options.text,
        icon: 'success',
        confirmButtonColor: getCSSVariable('--primary') || '#2563eb',
    });
}

async function error(options: AlertOptions): Promise<void> {
    await Swal.fire({
        title: options.title,
        text: options.text,
        icon: 'error',
        confirmButtonColor: getCSSVariable('--destructive') || '#dc2626',
    });
}

/**
 * Confirm a money-moving action AND capture which account it credits.
 *
 * Used for irreversible operations that deposit funds (e.g. remitting collected
 * COD cash). The account select is required, so the amount can never be posted
 * without an explicit choice. With no accounts to pick from, it degrades to a
 * plain confirm and returns a null account (backend falls back to cash).
 */
async function selectAccount(options: SelectAccountOptions): Promise<SelectAccountResult> {
    const {
        title,
        text,
        accounts,
        confirmButtonText = 'Confirm',
        cancelButtonText = 'Cancel',
    } = options;

    const confirmColor = getCSSVariable('--primary') || '#2563eb';
    const cancelColor = getCSSVariable('--muted-foreground') || '#64748b';

    // No accounts to choose from — just confirm the action.
    if (accounts.length === 0) {
        const confirmed = await confirm({
            title,
            text,
            icon: 'question',
            confirmButtonText,
            cancelButtonText,
        });

        return { confirmed, bankAccountId: null };
    }

    const result = await Swal.fire({
        title,
        text,
        icon: 'question',
        input: 'select',
        inputOptions: Object.fromEntries(accounts.map((a) => [String(a.id), a.account_name])),
        inputPlaceholder: 'Select an account',
        showCancelButton: true,
        confirmButtonColor: confirmColor,
        cancelButtonColor: cancelColor,
        confirmButtonText,
        cancelButtonText,
        // Required: block confirmation until an account is chosen.
        inputValidator: (value) => (value ? undefined : 'Please choose the account to credit.'),
    });

    if (!result.isConfirmed) {
        return { confirmed: false, bankAccountId: null };
    }

    return { confirmed: true, bankAccountId: result.value ? Number(result.value) : null };
}

export const popAlert = {
    confirm,
    success,
    error,
    selectAccount,
};
