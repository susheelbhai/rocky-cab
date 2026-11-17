// Notification bell for authenticated users on the guest header.
// Mirrors notification-bell.blade.php: only renders for a logged-in user
// when the notification.index route exists. Data comes from shared auth props.
import { usePage } from "@inertiajs/react";
import { NotificationComponent } from "@/components/notification/notification-component";

const routeExists = (name: string): boolean => {
    try {
        route(name);
        return true;
    } catch {
        return false;
    }
};

interface AuthNotification {
    id: string;
    href?: string;
    [key: string]: unknown;
}

export default function GuestNotificationBell() {
    const auth = (usePage().props as unknown as {
        auth?: {
            user?: unknown;
            unread_notifications_count?: number;
            unread_notifications?: AuthNotification[];
        };
    }).auth;

    if (!auth?.user || !routeExists('notification.index')) {
        return null;
    }

    const unreadNotificationsCount = auth?.unread_notifications_count ?? 0;
    const unreadNotifications = (auth?.unread_notifications ?? []).map((notification) => {
        notification.href = route('notification.show', notification.id);
        return notification;
    });

    const notificationData = {
        unreadNotificationsCount,
        unreadNotifications: unreadNotifications as never,
        all_notifications_url: route('notification.index'),
    };

    return <NotificationComponent notificationData={notificationData} />;
}
