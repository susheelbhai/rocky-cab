import { FileSignature, Layout } from "lucide-react";

export const main = [
    {
        title: "Projects",
        icon: Layout,
        children: [
            {
                title: "All Projects",
                routeName: "admin.project.index",
                icon: Layout,
            },
            {
                title: "Create Projects",
                routeName: "admin.project.create",
                icon: FileSignature,
            },
        ],
    },
];
