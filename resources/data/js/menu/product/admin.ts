import { Box, FolderTree, MessageSquare } from "lucide-react";

export const main = [
    {
        title: "Product",
        icon: Box,
        children: [
            {
                title: "Category",
                routeName: "admin.product_category.index",
                icon: FolderTree,
            },
            {
                title: "Product Enquiry",
                routeName: "admin.productEnquiry.index",
                icon: MessageSquare,
            },
            {
                title: "All Product",
                routeName: "admin.product.index",
                icon: Box,
            },
        ],
    },
];
