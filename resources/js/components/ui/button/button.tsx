import { cn } from '@/lib/utils';
import { ButtonComponent } from './button-component';
import { LinkComponent } from './link-component';
import { handleDelete, handleSubmit } from './button-handlers';
import { StyleIt } from './button-styles';
import type { ButtonProps } from './button-types';

export default function Button({
    className = '',
    href,
    size = 'small',
    style,
    text,
    children,
    method,
    data,
    confirmTitle,
    confirmText,
    confirmButtonText,
    ...props
}: ButtonProps) {
    // Auto-set style to 'destructive' if method is 'delete' and style is not provided
    const finalStyle = style ?? (method === 'delete' ? 'destructive' : 'primary');

    const confirmOptions = { confirmTitle, confirmText, confirmButtonText };

    // 1) if it's a post action, call the "other" component:
    if (method === 'post') {
        return (
            <ButtonComponent
                className={cn(StyleIt(finalStyle), className)}
                size={size}
                onClick={() => handleSubmit(href || '', confirmOptions, data)}
                {...props}
            >
                {text ?? children}
            </ButtonComponent>
        );
    }
    if (method === 'delete') {
        return (
            <ButtonComponent
                className={cn(StyleIt(finalStyle), className)}
                size={size}
                onClick={() => handleDelete(href || '', confirmOptions)}
                {...props}
            >
                {text ?? children}
            </ButtonComponent>
        );
    }

    // 2) otherwise, your existing split logic:
    if (!href) {
        return (
            <ButtonComponent className={cn(StyleIt(finalStyle), className)} size={size} {...props}>
                {text ?? children}
            </ButtonComponent>
        );
    } else {
        return (
            <LinkComponent href={href} className={cn(StyleIt(finalStyle), className, 'block')} size={size} {...props}>
                {text ?? children}
            </LinkComponent>
        );
    }
}

// Also export as named export for compatibility with existing imports
export { Button };
