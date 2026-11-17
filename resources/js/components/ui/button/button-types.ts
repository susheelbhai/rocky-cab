import React from 'react';

export type ButtonProps = {
    className?: string;
    href?: string;
    size?: 'small' | 'medium' | 'full' | 'icon' | 'sm' | 'lg';
    style?: 'primary' | 'secondary' | 'success' | 'warning' | 'destructive';
    text?: string;
    children?: React.ReactNode;
    /** HTTP method or other action; catch 'delete' specially */
    method?: string;
    /** Data to send as request body for post/delete methods (optional, defaults to {}) */
    data?: Record<string, unknown>;
    /** Custom confirmation dialog title (optional, falls back to default) */
    confirmTitle?: string;
    /** Custom confirmation dialog text (optional, falls back to default) */
    confirmText?: string;
    /** Custom confirmation button text (optional, falls back to default) */
    confirmButtonText?: string;
    /** allow any other prop (e.g. data-*, aria-*, etc.) */
    [key: string]: unknown;
};
