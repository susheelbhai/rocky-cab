import { BookOpen, FileSignature } from "lucide-react";

export const main = [
    {
        title: "Blogs",
        icon: BookOpen,
        children: [
            {
                title: "All Blog",
                routeName: "admin.blog.index",
                icon: BookOpen,
            },
            {
                title: "Create Blog",
                routeName: "admin.blog.create",
                icon: FileSignature,
            },
        ],
    },
];
