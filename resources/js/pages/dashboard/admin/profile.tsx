import { Transition } from "@headlessui/react";
import { Head, Link, useForm, usePage } from "@inertiajs/react";
import { type FormEventHandler, useEffect, useRef, useState } from "react";
import { Camera } from "lucide-react";

import HeadingSmall from "@/components/ui/typography/heading-small";
import InputError from "@/components/form/input/input-error";
import { Button } from "@/components/ui/button/button";
import { Input } from "@/components/form/input/input";
import { Label } from "@/components/form/input/label";
import ContactChangeConfirm from "@/components/user/contact-change-confirm";
import AppLayout from "@/layouts/admin/app-layout";
import { type SharedData } from "@/types";
import SettingsLayout from "../../../themes/admin_default/settings/layout";
import { sidebarNavItems } from "./data";

type ProfileForm = {
    _method: string;
    name: string;
    email: string;
    phone: string;
    profile_pic: File | string;
};

export default function Profile({
    mustVerifyEmail,
    status,
    pendingContactChanges = {},
}: {
    mustVerifyEmail: boolean;
    status?: string;
    pendingContactChanges?: { email?: string; phone?: string };
}) {
    const { auth } = usePage<SharedData>().props;
    const fileInputRef = useRef<HTMLInputElement>(null);
    const [previewUrl, setPreviewUrl] = useState<string | null>(null);

    const currentProfilePic = (auth.user as any).profile_pic as string | undefined;

    const { data, setData, post, errors, processing, recentlySuccessful } =
        useForm<ProfileForm>({
            _method: "patch",
            name: auth.user.name,
            email: auth.user.email,
            phone: (auth.user.phone as string) || "",
            profile_pic: "",
        });

    // After an OTP-confirmed contact change, the page props (auth.user) update
    // but useForm keeps its initially-seeded values. Re-sync email/phone so the
    // inputs reflect the newly confirmed value without a full page refresh.
    useEffect(() => {
        setData("email", auth.user.email);
        setData("phone", (auth.user.phone as string) || "");
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [auth.user.email, auth.user.phone]);

    const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0];
        if (file) {
            setData("profile_pic", file);
            setPreviewUrl(URL.createObjectURL(file));
        }
    };

    const submit: FormEventHandler = (e) => {
        e.preventDefault();

        post(route("admin.profile.update"), {
            preserveScroll: true,
            forceFormData: true,
        });
    };

    const displayImage = previewUrl || currentProfilePic || "/images/avatar.svg";

    return (
        <AppLayout>
            <Head title="Profile settings" />

            <SettingsLayout sidebarNavItems={sidebarNavItems}>
                <div className="space-y-6">
                    <HeadingSmall
                        title="Profile information"
                        description="Update your name and email address"
                    />

                    <form onSubmit={submit} className="space-y-6">
                        <div className="grid gap-2">
                            <Label>Profile picture</Label>
                            <div className="flex items-center gap-4">
                                <div className="relative">
                                    <img
                                        src={displayImage}
                                        alt="Profile"
                                        className="h-20 w-20 rounded-full object-cover border border-border"
                                    />
                                    <button
                                        type="button"
                                        onClick={() => fileInputRef.current?.click()}
                                        className="absolute bottom-0 right-0 flex h-7 w-7 cursor-pointer items-center justify-center rounded-full bg-primary text-primary-foreground shadow-sm hover:bg-primary/90"
                                    >
                                        <Camera className="h-3.5 w-3.5" />
                                    </button>
                                </div>
                                <div className="text-sm text-muted-foreground">
                                    Click the camera icon to upload a new photo
                                </div>
                            </div>
                            <input
                                ref={fileInputRef}
                                type="file"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                className="hidden"
                                onChange={handleFileChange}
                            />
                            <InputError className="mt-1" message={errors.profile_pic} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="name">Name</Label>

                            <Input
                                id="name"
                                className="mt-1 block w-full"
                                value={data.name}
                                onChange={(e) =>
                                    setData("name", e.target.value)
                                }
                                required
                                autoComplete="name"
                                placeholder="Full name"
                            />

                            <InputError
                                className="mt-2"
                                message={errors.name}
                            />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="email">Email address</Label>

                            <Input
                                id="email"
                                type="email"
                                className="mt-1 block w-full"
                                value={data.email}
                                onChange={(e) =>
                                    setData("email", e.target.value)
                                }
                                required
                                autoComplete="username"
                                placeholder="Email address"
                            />

                            <InputError
                                className="mt-2"
                                message={errors.email}
                            />
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="phone">Phone</Label>

                            <Input
                                id="phone"
                                type="tel"
                                className="mt-1 block w-full"
                                value={data.phone}
                                onChange={(e) =>
                                    setData("phone", e.target.value)
                                }
                                required
                                autoComplete="tel"
                                placeholder="Phone number"
                            />

                            <InputError
                                className="mt-2"
                                message={errors.phone}
                            />
                        </div>

                        {mustVerifyEmail &&
                            auth.user.email_verified_at === null && (
                                <div>
                                    <p className="-mt-4 text-sm text-muted-foreground">
                                        Your email address is unverified.{" "}
                                        <Link
                                            href={route("verification.send")}
                                            method="post"
                                            as="button"
                                            className="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                                        >
                                            Click here to resend the
                                            verification email.
                                        </Link>
                                    </p>

                                    {status === "verification-link-sent" && (
                                        <div className="mt-2 text-sm font-medium text-green-600">
                                            A new verification link has been
                                            sent to your email address.
                                        </div>
                                    )}
                                </div>
                            )}

                        <div className="flex items-center gap-4">
                            <Button disabled={processing}>Save</Button>

                            <Transition
                                show={recentlySuccessful}
                                enter="transition ease-in-out"
                                enterFrom="opacity-0"
                                leave="transition ease-in-out"
                                leaveTo="opacity-0"
                            >
                                <p className="text-sm text-neutral-600">
                                    Saved
                                </p>
                            </Transition>
                        </div>
                    </form>

                    <ContactChangeConfirm
                        pending={pendingContactChanges}
                        confirmUrl={route('admin.profile.confirm-contact-change')}
                        cancelUrl={route('admin.profile.cancel-contact-change')}
                        resendUrl={route('admin.profile.resend-contact-change')}
                    />
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
