import {
    FileSignature,
    FileText,
    Home,
    Image,
    Info,
    Layout,
    Link2,
    MessageSquare,
    Newspaper,
    Phone,
    Presentation,
    ScrollText,
    Shield,
    ShieldCheck,
} from "lucide-react";

export const main = [
    {
        title: "User Query",
        routeName: "admin.userQuery.index",
        icon: MessageSquare,
    },
    {
        title: "Newsletter",
        routeName: "admin.newsletter.index",
        icon: Newspaper,
    },
    {
        title: "Marquee",
        routeName: "admin.marquee.index",
        icon: ScrollText,
    },
    {
        title: "Gallery",
        routeName: "admin.gallery.index",
        icon: Image,
    },
    {
        title: "Hero Slider",
        routeName: "admin.hero-slider.index",
        icon: Presentation,
    },
    {
        title: "Pages",
        icon: FileText,
        children: [
            { title: "Auth", routeName: "admin.pages.authPage", icon: Home },
            { title: "Home", routeName: "admin.pages.homePage", icon: Home },
            { title: "About Us", routeName: "admin.pages.aboutPage", icon: Info },
            { title: "Contact Us", routeName: "admin.pages.contactPage", icon: Phone },
            { title: "Testimonial", routeName: "admin.testimonial.index", icon: MessageSquare },
            { title: "Team", routeName: "admin.team.index", icon: MessageSquare },
            { title: "Portfolio", routeName: "admin.portfolio.index", icon: Image },
            { title: "FAQ", routeName: "admin.faq.index", icon: Image },
            { title: "Terms & Conditions", routeName: "admin.pages.tncPage", icon: FileSignature },
            { title: "Privacy Policy", routeName: "admin.pages.privacyPage", icon: ShieldCheck },
            { title: "Refund Policy", routeName: "admin.pages.refundPage", icon: ShieldCheck },
            { title: "DPDP Consent", routeName: "admin.pages.dpdpPage", icon: Shield },
        ],
    },
    {
        title: "Layouts",
        icon: Layout,
        children: [
            {
                title: "Footer",
                href: null,
                icon: Layout,
                children: [
                    { title: "Important Links", routeName: "admin.important_links.index", icon: Link2 },
                ],
            },
        ],
    },
];
