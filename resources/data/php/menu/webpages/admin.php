<?php

return [
    'main' => [
        ['name' => 'User Query', 'icon' => 'fas fa-clipboard-question', 'route' => 'admin.userQuery.index'],
        ['name' => 'Newsletter', 'icon' => 'fas fa-newspaper', 'route' => 'admin.newsletter.index'],
        ['name' => 'Marquee', 'icon' => 'fas fa-scroll', 'route' => 'admin.marquee.index'],
        ['name' => 'Gallery', 'icon' => 'fas fa-image', 'route' => 'admin.gallery.index'],
        ['name' => 'Hero Slider', 'icon' => 'fas fa-display', 'route' => 'admin.hero-slider.index'],
        [
            'name' => 'Pages',
            'icon' => 'fas fa-file-alt',
            'children' => [
                ['name' => 'Auth', 'icon' => 'fas fa-house', 'route' => 'admin.pages.authPage'],
                ['name' => 'Home', 'icon' => 'fas fa-house', 'route' => 'admin.pages.homePage'],
                ['name' => 'About Us', 'icon' => 'fas fa-circle-info', 'route' => 'admin.pages.aboutPage'],
                ['name' => 'Contact Us', 'icon' => 'fas fa-envelope', 'route' => 'admin.pages.contactPage'],
                ['name' => 'Testimonial', 'icon' => 'fas fa-quote-right', 'route' => 'admin.testimonial.index'],
                ['name' => 'Team', 'icon' => 'fas fa-users', 'route' => 'admin.team.index'],
                ['name' => 'Portfolio', 'icon' => 'fas fa-images', 'route' => 'admin.portfolio.index'],
                ['name' => 'FAQ', 'icon' => 'fas fa-circle-question', 'route' => 'admin.faq.index'],
                ['name' => 'Terms & Conditions', 'icon' => 'fas fa-file-contract', 'route' => 'admin.pages.tncPage'],
                ['name' => 'Privacy Policy', 'icon' => 'fas fa-shield-halved', 'route' => 'admin.pages.privacyPage'],
                ['name' => 'Refund Policy', 'icon' => 'fas fa-rotate-left', 'route' => 'admin.pages.refundPage'],
                ['name' => 'DPDP Consent', 'icon' => 'fas fa-user-shield', 'route' => 'admin.pages.dpdpPage'],
            ],
        ],
        [
            'name' => 'Layouts',
            'icon' => 'fab fa-pagelines',
            'sub_groups' => [
                [
                    'name' => 'Footer',
                    'icon' => 'fas fa-table-columns',
                    'children' => [
                        ['name' => 'Important Links', 'icon' => 'fas fa-link', 'route' => 'admin.important_links.index'],
                    ],
                ],
            ],
        ],
    ],
];
