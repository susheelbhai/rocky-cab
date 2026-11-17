import { useState } from 'react';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/overlay/dialog';

// route() is provided globally by Ziggy via @routes Blade directive
declare function route(name: string, params?: Record<string, string | number>): string;

interface ExportButtonProps {
    /** Ziggy route name, e.g. 'admin.export.orders' */
    routeName: string;
    /** Optional route model binding params */
    routeParams?: Record<string, string | number>;
    /** Button label (default: "Export") */
    label?: string;
    /** Whether to show a status filter input */
    showStatusFilter?: boolean;
    /** Whether to show a stock_status filter input */
    showStockStatusFilter?: boolean;
    /** Available status options (if not provided, a free-text input is shown) */
    statusOptions?: { value: string; label: string }[];
}

type ModalState = 'filters' | 'too_many_rows' | 'email_queued';

export default function ExportButton({
    routeName,
    routeParams = {},
    label = 'Export',
    showStatusFilter = false,
    showStockStatusFilter = false,
    statusOptions,
}: ExportButtonProps) {
    const [open, setOpen] = useState(false);
    const [loading, setLoading] = useState(false);
    const [modalState, setModalState] = useState<ModalState>('filters');
    const [error, setError] = useState<string | null>(null);
    const [rowCount, setRowCount] = useState<number | null>(null);

    // Filter state
    const [format, setFormat] = useState<'pdf' | 'excel'>('excel');
    const [dateFrom, setDateFrom] = useState('');
    const [dateTo, setDateTo] = useState('');
    const [status, setStatus] = useState('');
    const [stockStatus, setStockStatus] = useState('');

    // Email state — populated from the server response (auth user's email)
    const [confirmedEmail, setConfirmedEmail] = useState('');

    const handleOpen = () => {
        setError(null);
        setModalState('filters');
        setRowCount(null);
        setOpen(true);
    };

    const handleClose = () => {
        if (!loading) {
            setOpen(false);
            setModalState('filters');
        }
    };

    const buildParams = (extra: Record<string, string> = {}): Record<string, string> => {
        const params: Record<string, string> = { format, ...extra };
        if (dateFrom) params.date_from = dateFrom;
        if (dateTo) params.date_to = dateTo;
        if (showStatusFilter && status) params.status = status;
        if (showStockStatusFilter && stockStatus) params.stock_status = stockStatus;
        return params;
    };

    const handleExport = async () => {
        setError(null);

        if (dateFrom && dateTo && dateFrom > dateTo) {
            setError('Date From cannot be later than Date To.');
            return;
        }

        const params = buildParams();
        const baseUrl = route(routeName, routeParams);
        const url = `${baseUrl}?${new URLSearchParams(params).toString()}`;

        setLoading(true);

        try {
            // HEAD request to check row count before triggering download
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
            });

            if (response.status === 422) {
                const data = await response.json();
                if (data.too_many_rows) {
                    setRowCount(data.row_count);
                    setModalState('too_many_rows');
                    setLoading(false);
                    return;
                }
                // Other validation error
                setError(data.message ?? 'Validation error. Please check your filters.');
                setLoading(false);
                return;
            }

            if (!response.ok) {
                setError(`Export failed (${response.status}). Please try again.`);
                setLoading(false);
                return;
            }
        } catch {
            // Network error — still attempt the download
        }

        // Trigger native browser download
        setOpen(false);
        window.location.href = url;

        // The browser handles the download in the background. Clear loading
        // state after a short delay — the file save dialog / download bar
        // appears almost immediately for streamed responses.
        setTimeout(() => setLoading(false), 3000);
    };

    const handleQueueEmail = async () => {
        setError(null);
        setLoading(true);

        // Derive the export type from the route name (e.g. 'admin.export.orders' → 'orders')
        const exportType = routeName.split('.').pop() ?? '';
        const queueUrl = route('admin.export.queue');

        const body = new URLSearchParams({
            export_type: exportType,
            format,
        });
        if (dateFrom) body.set('date_from', dateFrom);
        if (dateTo) body.set('date_to', dateTo);
        if (showStatusFilter && status) body.set('status', status);
        if (showStockStatusFilter && stockStatus) body.set('stock_status', stockStatus);

        try {
            const csrfToken = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '';
            const response = await fetch(queueUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: body.toString(),
            });

            if (response.ok || response.status === 202) {
                const data = await response.json().catch(() => ({}));
                setConfirmedEmail(data.email ?? '');
                setModalState('email_queued');
            } else {
                const data = await response.json().catch(() => ({}));
                setError(data.message ?? 'Failed to queue export. Please try again.');
            }
        } catch {
            setError('Network error. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    const stockStatusOptions = [
        { value: '', label: 'All' },
        { value: 'in_stock', label: 'In Stock' },
        { value: 'low_stock', label: 'Low Stock' },
        { value: 'out_of_stock', label: 'Out of Stock' },
    ];

    return (
        <>
            {/* Trigger button */}
            <button
                type="button"
                onClick={handleOpen}
                disabled={loading}
                className="inline-flex cursor-pointer items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-60 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
            >
                {loading ? (
                    <>
                        <svg className="h-4 w-4 animate-spin text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z" />
                        </svg>
                        Exporting…
                    </>
                ) : (
                    <>
                        <svg className="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                        </svg>
                        {label}
                    </>
                )}
            </button>

            <Dialog open={open} onOpenChange={(v) => !v && handleClose()}>
                <DialogContent className="max-w-md">

                    {/* ── Filters screen ── */}
                    {modalState === 'filters' && (
                        <>
                            <DialogHeader>
                                <DialogTitle>Export</DialogTitle>
                            </DialogHeader>

                            <div className="flex flex-col gap-4">
                                {/* Format */}
                                <div>
                                    <label className="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                        Format <span className="text-red-500">*</span>
                                    </label>
                                    <div className="flex gap-3">
                                        {(['excel', 'pdf'] as const).map((f) => (
                                            <label key={f} className="flex cursor-pointer items-center gap-2">
                                                <input
                                                    type="radio"
                                                    name="export-format"
                                                    value={f}
                                                    checked={format === f}
                                                    onChange={() => setFormat(f)}
                                                    className="cursor-pointer accent-indigo-600"
                                                />
                                                <span className="text-sm capitalize text-gray-700 dark:text-gray-300">
                                                    {f === 'excel' ? 'Excel (.xlsx)' : 'PDF'}
                                                </span>
                                            </label>
                                        ))}
                                    </div>
                                </div>

                                {/* Date range */}
                                <div className="grid grid-cols-2 gap-3">
                                    <div>
                                        <label htmlFor="export-date-from" className="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Date From
                                        </label>
                                        <input
                                            id="export-date-from"
                                            type="date"
                                            value={dateFrom}
                                            onChange={(e) => setDateFrom(e.target.value)}
                                            className="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="export-date-to" className="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Date To
                                        </label>
                                        <input
                                            id="export-date-to"
                                            type="date"
                                            value={dateTo}
                                            onChange={(e) => setDateTo(e.target.value)}
                                            className="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
                                        />
                                    </div>
                                </div>

                                {/* Status filter */}
                                {showStatusFilter && (
                                    <div>
                                        <label htmlFor="export-status" className="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Status
                                        </label>
                                        {statusOptions ? (
                                            <select
                                                id="export-status"
                                                value={status}
                                                onChange={(e) => setStatus(e.target.value)}
                                                className="w-full cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
                                            >
                                                <option value="">All statuses</option>
                                                {statusOptions.map((opt) => (
                                                    <option key={opt.value} value={opt.value}>{opt.label}</option>
                                                ))}
                                            </select>
                                        ) : (
                                            <input
                                                id="export-status"
                                                type="text"
                                                value={status}
                                                onChange={(e) => setStatus(e.target.value)}
                                                placeholder="Leave blank for all"
                                                className="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
                                            />
                                        )}
                                    </div>
                                )}

                                {/* Stock status filter */}
                                {showStockStatusFilter && (
                                    <div>
                                        <label htmlFor="export-stock-status" className="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Stock Status
                                        </label>
                                        <select
                                            id="export-stock-status"
                                            value={stockStatus}
                                            onChange={(e) => setStockStatus(e.target.value)}
                                            className="w-full cursor-pointer rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200"
                                        >
                                            {stockStatusOptions.map((opt) => (
                                                <option key={opt.value} value={opt.value}>{opt.label}</option>
                                            ))}
                                        </select>
                                    </div>
                                )}

                                {error && (
                                    <p className="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300">
                                        {error}
                                    </p>
                                )}
                            </div>

                            <DialogFooter>
                                <button type="button" onClick={handleClose} className="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                    Cancel
                                </button>
                                <button type="button" onClick={handleExport} disabled={loading} className="inline-flex cursor-pointer items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                                    <svg className="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                    </svg>
                                    Export
                                </button>
                            </DialogFooter>
                        </>
                    )}

                    {/* ── Too many rows screen ── */}
                    {modalState === 'too_many_rows' && (
                        <>
                            <DialogHeader>
                                <DialogTitle>Too many rows to export directly</DialogTitle>
                            </DialogHeader>

                            <div className="flex flex-col gap-4">
                                <div className="rounded-md bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                    <p className="font-medium">
                                        This export contains <strong>{rowCount?.toLocaleString()}</strong> rows, which exceeds the direct download limit of <strong>1,000</strong>.
                                    </p>
                                    <p className="mt-1">
                                        Please apply filters to reduce the data, or click <strong>"Email me the export"</strong> to receive the full export at your registered email address.
                                    </p>
                                </div>

                                {format === 'pdf' && (
                                    <div className="rounded-md bg-blue-50 px-4 py-3 text-sm text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                        <strong>Note:</strong> Since this export has more than 1,000 rows, it will be emailed as a CSV file. PDF is not supported for large datasets.
                                    </div>
                                )}

                                {error && (
                                    <p className="rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-900/30 dark:text-red-300">
                                        {error}
                                    </p>
                                )}
                            </div>

                            <DialogFooter>
                                <button type="button" onClick={() => setModalState('filters')} className="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700">
                                    ← Back to filters
                                </button>
                                <button type="button" onClick={handleQueueEmail} disabled={loading} className="inline-flex cursor-pointer items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                                    <svg className="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {loading ? 'Queuing…' : 'Email me the export'}
                                </button>
                            </DialogFooter>
                        </>
                    )}

                    {/* ── Email queued confirmation screen ── */}
                    {modalState === 'email_queued' && (
                        <>
                            <DialogHeader>
                                <DialogTitle>Export queued</DialogTitle>
                            </DialogHeader>

                            <div className="flex flex-col items-center gap-4 py-4 text-center">
                                <div className="flex h-14 w-14 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30">
                                    <svg className="h-7 w-7 text-green-600 dark:text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" strokeWidth={2} aria-hidden="true">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <p className="text-sm text-gray-700 dark:text-gray-300">
                                    Your export is being prepared and will be sent to <strong>{confirmedEmail}</strong> once it's ready.
                                </p>
                            </div>

                            <DialogFooter>
                                <button type="button" onClick={handleClose} className="cursor-pointer rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                                    Done
                                </button>
                            </DialogFooter>
                        </>
                    )}

                </DialogContent>
            </Dialog>
        </>
    );
}
