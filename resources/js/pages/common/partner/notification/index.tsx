import { Head, usePage, router } from '@inertiajs/react';
import { Bell, BellDot, ExternalLink } from 'lucide-react';
import Pagination from '@/components/table/pagination';
import TableCard from '@/components/table/table-card';
import AppLayout from '@/layouts/partner/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Notifications',
        href: '/partner/notifications',
    },
];

interface NotificationData {
    id: string;
    created_date_time: string;
    read_at: string | null;
    data: {
        type: string;
        title: string;
    };
}

interface PageProps extends SharedData {
    data: {
        data: NotificationData[];
        [key: string]: unknown;
    };
}

function formatCategory(type: string): string {
    return type
        .replace(/_/g, ' ')
        .replace(/\b\w/g, (c) => c.toUpperCase());
}

function getCategoryColor(type: string): string {
    if (type.includes('contact')) return 'bg-primary/10 text-primary';
    if (type.includes('order')) return 'bg-success/10 text-success';
    if (type.includes('register') || type.includes('application')) return 'bg-warning/10 text-warning';
    if (type.includes('return') || type.includes('complaint')) return 'bg-destructive/10 text-destructive';
    return 'bg-muted text-muted-foreground';
}

export default function Notification() {
    const { data } = usePage<PageProps>().props;
    const items = data?.data || [];
    const hasUnread = items.some((item) => !item.read_at);

    const handleMarkAllRead = () => {
        router.post(route('partner.notification.mark-all-read'), {}, {
            preserveScroll: true,
        });
    };

    const handleClick = (item: NotificationData) => {
        window.location.assign(route('partner.notification.show', item.id));
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Notifications" />

            <div className="mb-4 flex items-center justify-between">
                <div className="flex items-center gap-2">
                    <Bell className="h-5 w-5 text-primary" />
                    <h2 className="text-lg font-semibold text-foreground">All Notifications</h2>
                </div>
                {hasUnread && (
                    <button
                        onClick={handleMarkAllRead}
                        className="cursor-pointer text-sm font-medium text-primary hover:underline"
                    >
                        Mark all as read
                    </button>
                )}
            </div>

            <TableCard>
                {items.length === 0 ? (
                    <div className="flex flex-col items-center justify-center py-16 text-center">
                        <Bell className="mb-3 h-10 w-10 text-muted-foreground/40" />
                        <p className="text-muted-foreground">No notifications yet</p>
                    </div>
                ) : (
                    <div className="divide-y divide-border">
                        {items.map((item: NotificationData) => (
                            <div
                                key={item.id}
                                onClick={() => handleClick(item)}
                                onKeyDown={(e) => e.key === 'Enter' && handleClick(item)}
                                tabIndex={0}
                                role="button"
                                className={
                                    'flex cursor-pointer items-center gap-4 px-4 py-3 transition-colors hover:bg-muted/60' +
                                    (!item.read_at ? ' bg-card' : ' bg-muted/30')
                                }
                            >
                                <div className="flex-shrink-0">
                                    {!item.read_at ? (
                                        <BellDot className="h-5 w-5 text-primary" />
                                    ) : (
                                        <Bell className="h-5 w-5 text-muted-foreground/40" />
                                    )}
                                </div>

                                <div className="min-w-0 flex-1">
                                    <div className="flex items-center gap-2">
                                        <span
                                            className={
                                                'text-sm font-medium' +
                                                (!item.read_at ? ' text-foreground' : ' text-muted-foreground')
                                            }
                                        >
                                            {item.data.title}
                                        </span>
                                        <span
                                            className={
                                                'inline-flex items-center rounded-button px-2 py-0.5 text-xs font-medium ' +
                                                getCategoryColor(item.data.type)
                                            }
                                        >
                                            {formatCategory(item.data.type)}
                                        </span>
                                    </div>
                                    <p className="mt-0.5 text-xs text-muted-foreground">
                                        {item.created_date_time}
                                    </p>
                                </div>

                                <div className="flex-shrink-0">
                                    <ExternalLink className="h-4 w-4 text-muted-foreground/60" />
                                </div>
                            </div>
                        ))}
                    </div>
                )}
                <Pagination data={data} />
            </TableCard>
        </AppLayout>
    );
}
