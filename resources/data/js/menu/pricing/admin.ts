import { CircleDollarSign, FolderTree, LayoutList, ShoppingBag, Tag } from "lucide-react";

export const main = [
    {
        title: "Pricing",
        subfeature: "features.pricing",
        icon: CircleDollarSign,
        children: [
            {
                title: "Categories",
                routeName: "admin.pricing-category.index",
                icon: FolderTree,
            },
            {
                title: "Sub-Categories",
                routeName: "admin.pricing-sub-category.index",
                icon: LayoutList,
            },
            {
                title: "Plans",
                routeName: "admin.pricing-plan.index",
                icon: Tag,
            },
            {
                title: "Orders",
                routeName: "admin.pricing-order.index",
                icon: ShoppingBag,
            },
        ],
    },
];
