import { Link, usePage } from "@inertiajs/react";
import React, { useState } from "react";
import TextLink from "@/components/ui/button/text-link";
import { handleAvatarImageError, USER_AVATAR_FALLBACK_URL } from "@/lib/avatar-image-fallback";
import { subfeatureEnabled } from "@/lib/filter_menu";

// The guest-header Login button is a plain styled link (no confirm/post action),
// so we render it via TextLink instead of the full Button component. This keeps
// SweetAlert2 (pulled in by Button -> button-handlers -> pop-alert) off the
// guest critical path. Classes reproduce the previous Button output exactly.
const LOGIN_LINK_BASE =
    "mt-auto w-full cursor-pointer items-center rounded-button p-2 text-center bg-primary/80 text-primary-foreground hover:bg-primary block";
const LOGIN_LINK_DESKTOP = `${LOGIN_LINK_BASE} w-fit px-4 py-2 text-base inline-block px-4 py-2 text-sm font-medium`;
const LOGIN_LINK_MOBILE = `${LOGIN_LINK_BASE} w-fit px-3 py-1 text-sm`;

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
    subfeature?: string;
}

interface AuthSectionProps {
    isMobile?: boolean;
    profileItems: ProfileItem[];
    loginRoute: string;
}

// Helper to check if route exists
const routeExists = (name: string): boolean => {
    try {
        route(name);
        return true;
    } catch {
        return false;
    }
};

export default function AuthSection({
    isMobile = false,
    profileItems,
    loginRoute,
}: AuthSectionProps) {
    const page = usePage().props as {
        auth?: { user?: { profile_pic?: string } };
        subfeatures?: unknown;
    };
    const user = page.auth?.user;
    const loginExists = routeExists(loginRoute);
    const [profileOpen, setProfileOpen] = useState(false);

    const profileItems1 = loginExists
        ? profileItems.filter((item) => subfeatureEnabled(item.subfeature, page.subfeatures))
        : [];

    const regularItems = profileItems1.filter(
        (item) => !(item.routeName === "logout" && item.method === "post")
    );
    const logoutItem = profileItems1.find(
        (item) => item.routeName === "logout" && item.method === "post"
    );

    const renderProfileMenu = () => (
        <div
            className={
                isMobile
                    ? ""
                    : "absolute right-0 z-50 mt-2 w-48 overflow-hidden rounded-div bg-card shadow-lg ring-1 ring-border"
            }
        >
            <ul className="py-1 text-sm text-foreground">
                {regularItems.map((item: ProfileItem) => (
                    <li key={item.name}>
                        {item.method ? (
                            <Link
                                href={route(item.routeName)}
                                method={item.method as 'get' | 'post' | 'put' | 'patch' | 'delete'}
                                as="button"
                                className="block w-full px-4 py-2 text-left hover:bg-muted cursor-pointer"
                            >
                                {item.name}
                            </Link>
                        ) : (
                            <Link
                                href={route(item.routeName)}
                                className="block px-4 py-2 hover:bg-muted cursor-pointer"
                            >
                                {item.name}
                            </Link>
                        )}
                    </li>
                ))}
                {logoutItem && (
                    <li className="border-t border-border">
                        <Link
                            href={route(logoutItem.routeName)}
                            method="post"
                            as="button"
                            className="block w-full px-4 py-2 text-left text-destructive hover:bg-muted cursor-pointer"
                        >
                            {logoutItem.name}
                        </Link>
                    </li>
                )}
            </ul>
        </div>
    );

    // Desktop view
    if (!isMobile) {
        return (
            <div className="hidden items-center md:flex">
                {user ? (
                    <div className="relative ml-4">
                        <button
                            onClick={() => setProfileOpen((prev) => !prev)}
                            className="cursor-pointer flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border border-border bg-muted transition hover:border-primary"
                        >
                            <img
                                src={user?.profile_pic || USER_AVATAR_FALLBACK_URL}
                                alt="Profile"
                                className="h-full w-full object-cover"
                                onError={handleAvatarImageError}
                            />
                        </button>
                        {profileOpen && renderProfileMenu()}
                    </div>
                ) : loginExists ? (
                    <div className="ml-4">
                        <TextLink href={route(loginRoute)} className={LOGIN_LINK_DESKTOP}>
                            Login
                        </TextLink>
                    </div>
                ) : null}
            </div>
        );
    }

    // Mobile view
    return (
        <>
            {user ? (
                <div className="mt-3 border-t border-border pt-3">
                    <button
                        onClick={() => setProfileOpen((prev) => !prev)}
                        className="cursor-pointer flex items-center gap-2 rounded-div px-2 py-2"
                    >
                        <img
                            src={user?.profile_pic || USER_AVATAR_FALLBACK_URL}
                            alt="Profile"
                            className="h-9 w-9 rounded-full border border-border object-cover"
                            onError={handleAvatarImageError}
                        />
                        <span className="text-sm font-semibold">Account</span>
                    </button>
                    {profileOpen && (
                        <div className="mt-1 rounded-div border border-border bg-card">
                            {renderProfileMenu()}
                        </div>
                    )}
                </div>
            ) : loginExists ? (
                <div className="mt-3 border-t border-border pt-3">
                    <TextLink href={route(loginRoute)} className={LOGIN_LINK_MOBILE}>
                        Login
                    </TextLink>
                </div>
            ) : null}
        </>
    );
}
