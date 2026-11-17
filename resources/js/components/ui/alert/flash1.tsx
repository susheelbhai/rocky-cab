// resources/js/components/ui/alert/flash1.tsx

export type FlashType = "success" | "warning" | "error";

interface FlashMessageProps {
    type: FlashType;
    message: string;
    onClose?: () => void;
}

const colorClasses: Record<FlashType, string> = {
    success: "border-green-500 bg-green-50 text-green-700",
    warning: "border-yellow-500 bg-yellow-50 text-yellow-700",
    error: "border-red-500 bg-red-50 text-red-700",
};

const icons: Record<FlashType, React.ReactNode> = {
    success: (
        <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
    ),
    warning: (
        <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
            <line x1="12" y1="9" x2="12" y2="13"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
    ),
    error: (
        <svg xmlns="http://www.w3.org/2000/svg" className="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="15" y1="9" x2="9" y2="15"/>
            <line x1="9" y1="9" x2="15" y2="15"/>
        </svg>
    ),
};

export function FlashMessage({ type, message, onClose }: FlashMessageProps) {
    return (
        <div
            className={`fixed top-6 right-6 z-[9999] w-auto max-w-[320px] rounded-div border px-8 py-6 shadow-lg ${colorClasses[type]}`}
            role="alert"
        >
            <div className="flex items-center justify-between gap-3">
                <div className="flex items-center gap-2">
                    {icons[type]}
                    <span className="text-lg font-medium">{message}</span>
                </div>

                {onClose && (
                    <button
                        type="button"
                        onClick={onClose}
                        className="cursor-pointer text-xs font-semibold opacity-70 hover:opacity-100"
                        aria-label="Dismiss"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" className="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"/>
                            <line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                )}
            </div>
        </div>
    );
}
