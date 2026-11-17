import { Head, usePage } from '@inertiajs/react';
import { Settings, User } from 'lucide-react';
import AppLayout from '@/layouts/user/app-sidebar-layout';
import { type SharedData } from '@/types';

interface QuickLink {
    title: string;
    description: string;
    route: string;
    icon: string;
}

interface UserData {
    name: string;
    email: string;
    phone: string;
    profile_pic: string | null;
    created_date: string;
}

interface PageProps extends SharedData {
    user: UserData;
    quickLinks: QuickLink[];
}

const iconMap: Record<string, typeof User> = {
    user: User,
    settings: Settings,
};

export default function Dashboard() {
    const { user, quickLinks } = usePage<PageProps>().props as unknown as {
        user: UserData;
        quickLinks: QuickLink[];
    };

    return (
        <AppLayout title="Dashboard">
            <Head title="Dashboard" />
            <div className="mx-auto w-full max-w-4xl px-4 py-8">
                {/* Welcome Section */}
                <div className="mb-8 rounded-div border border-border bg-card p-6">
                    <div className="flex items-center gap-4">
                        {user.profile_pic ? (
                            <img
                                src={user.profile_pic}
                                alt=""
                                className="h-16 w-16 rounded-full object-cover"
                            />
                        ) : (
                            <div className="flex h-16 w-16 items-center justify-center rounded-full bg-primary/10">
                                <User className="h-8 w-8 text-primary" />
                            </div>
                        )}
                        <div>
                            <h1 className="text-2xl font-semibold text-foreground">
                                Welcome back, {user.name}
                            </h1>
                            <p className="mt-1 text-sm text-muted-foreground">
                                {user.email}
                            </p>
                        </div>
                    </div>
                </div>

                {/* Account Details */}
                <div className="mb-8 rounded-div border border-border bg-card p-6">
                    <h2 className="mb-4 text-lg font-medium text-foreground">Account Details</h2>
                    <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <p className="text-xs font-semibold uppercase text-muted-foreground">Name</p>
                            <p className="mt-1 text-sm text-foreground">{user.name}</p>
                        </div>
                        <div>
                            <p className="text-xs font-semibold uppercase text-muted-foreground">Email</p>
                            <p className="mt-1 text-sm text-foreground">{user.email}</p>
                        </div>
                        <div>
                            <p className="text-xs font-semibold uppercase text-muted-foreground">Phone</p>
                            <p className="mt-1 text-sm text-foreground">{user.phone || 'Not added'}</p>
                        </div>
                        <div>
                            <p className="text-xs font-semibold uppercase text-muted-foreground">Member Since</p>
                            <p className="mt-1 text-sm text-foreground">{user.created_date}</p>
                        </div>
                    </div>
                </div>

                {/* Quick Links */}
                <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    {quickLinks.map((link, index) => {
                        const Icon = iconMap[link.icon] || User;
                        return (
                            <a
                                key={index}
                                href={route(link.route)}
                                className="cursor-pointer rounded-div border border-border bg-card p-5 transition-colors hover:bg-accent"
                            >
                                <div className="flex items-start gap-3">
                                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary/10">
                                        <Icon className="h-5 w-5 text-primary" />
                                    </div>
                                    <div>
                                        <h3 className="font-medium text-foreground">{link.title}</h3>
                                        <p className="mt-1 text-sm text-muted-foreground">{link.description}</p>
                                    </div>
                                </div>
                            </a>
                        );
                    })}
                </div>
            </div>
        </AppLayout>
    );
}
