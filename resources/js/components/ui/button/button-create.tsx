import { Plus } from "lucide-react";
import { cn } from "@/lib/utils";
import Button from "./button";

export default function ButtonCreate({
    href,
    text,
    className = "mt-4",
    size = "small",
}: {
    href: string;
    text: string;
    className?: string;
    size?: "small" | "medium" | "full" | "icon" | "sm" | "lg";
}) {
    return (
        <div className={cn(className)}>
            <Button href={href} size={size}>
                <div className="flex items-center gap-3">
                    <Plus size={16} />

                    {/* Vertical bar that stretches to match row height */}
                    <div className="self-stretch border-l border-white mx-0" />

                    <span>{text}</span>
                </div>
            </Button>
        </div>
    );
}
