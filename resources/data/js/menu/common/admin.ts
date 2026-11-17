import {
    Calendar,
    FileEdit,
    FileText,
    FileUp,
    ImageUp,
    Key,
    ListFilter,
    Puzzle,
    Notebook,
    Shield,
    User,
    Users,
    Users2,
    Workflow,
} from "lucide-react";

export const main = [
    {
        title: "Admin",
        routeName: "admin.admin.index",
        icon: Users2,
        permission: ["all rights"],
        children: [
            {
                title: "All Admin",
                routeName: "admin.admin.index",
                permission: ["all rights"],
                icon: Notebook,
            },
            {
                title: "Role",
                routeName: "admin.role.index",
                icon: Shield,
                permission: ["all rights"],
            },
            {
                title: "Permission",
                routeName: "admin.permission.index",
                icon: Key,
                permission: ["all rights"],
            },
        ],
    },
    {
        title: "Partner",
        routeName: "admin.partner.index",
        icon: Users,
    },
    {
        title: "Users",
        icon: Users,
        children: [
            {
                title: "Customer",
                routeName: "admin.user.index",
                icon: User,
            },
        ],
    },
    {
        title: "Forms",
        icon: FileText,
        children: [
            {
                title: "Simple",
                routeName: "admin.forms.simple",
                icon: Notebook,
            },
            {
                title: "Editor",
                routeName: "admin.forms.editor",
                icon: FileEdit,
            },
            { title: "Date", routeName: "admin.forms.date", icon: Calendar },
            {
                title: "Select",
                routeName: "admin.forms.select",
                icon: ListFilter,
            },
            { title: "File", routeName: "admin.forms.file", icon: FileUp },
            { title: "Image", routeName: "admin.forms.image", icon: ImageUp },
            { title: "Other", routeName: "admin.forms.other", icon: Puzzle },
            {
                title: "Wizard",
                routeName: "admin.forms.wizard",
                icon: Workflow,
            },
        ],
    },
];
