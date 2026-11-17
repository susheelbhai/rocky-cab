<?php

/**
 * Export to PHP Array plugin for phpMyAdmin
 *
 * @version 5.2.3
 */
$page_dpdp = [
    [
        'id' => 1,
        'created_at' => '2026-09-16 00:00:00',
        'updated_at' => '2026-09-16 00:00:00',
        'is_active' => 1,
        'title' => 'We value your privacy',
        'description' => 'We process personal data as a Data Fiduciary under India\'s Digital Personal Data Protection Act, 2023. Please review the purposes below and choose which processing you consent to. You may withdraw optional consent at any time.',
        'data_fiduciary_name' => 'Data Fiduciary',
        'grievance_email' => null,
        'accept_label' => 'Accept all',
        'reject_label' => 'Reject optional',
        'manage_label' => 'Manage preferences',
        'save_label' => 'Save preferences',
        'privacy_url' => '/privacy',
        'cookie_expiry_days' => 365,
        'purposes' => '[{"key":"necessary","title":"Necessary","description":"Required for the site to function. Cannot be switched off.","required":true},{"key":"functional","title":"Functional","description":"Remembers your preferences and improves usability.","required":false},{"key":"analytics","title":"Analytics","description":"Helps us understand how visitors use this site.","required":false},{"key":"marketing","title":"Marketing","description":"Used to deliver relevant offers and measure campaigns.","required":false}]',
    ],
];
$dpdp_consent_logs = [];
/**
 * Database `saanvi`
 */

/* `saanvi`.`admins` */
$admins = [
    ['id' => '1', 'created_at' => '2024-03-23 09:22:02', 'updated_at' => '2024-04-07 14:24:26', 'name' => 'Susheel Kumar Singh', 'email' => 'admin@gmail.com', 'phone' => '7979851485', 'email_verified_at' => '2024-03-23 09:22:02', 'password' => '$2y$12$hI2X.nQ2/fRRCllbZYCYP.RZMOX5REcBTktcwZ7cpVlNVelY0Y.ki', 'two_factor_secret' => null, 'two_factor_recovery_codes' => null, 'two_factor_confirmed_at' => null, 'address' => null, 'city' => null, 'state_id' => null, 'dob' => null, 'avatar' => null, 'remember_token' => 'c983AmI82JJZf7maNXNXqxI5tJaQWcOjjf6yz0DigEGdl4xuzWkCwCnNCoiQ', 'google_id' => null, 'facebook_id' => null, 'x_id' => null, 'linkedin_id' => null, 'github_id' => null, 'gitlab_id' => null, 'bitbucket_id' => null, 'slack_id' => null, 'apple_id' => null, 'amazon_id' => null],
];

/* `saanvi`.`blogs` */
$blogs = [
];

/* `saanvi`.`blog_comments` */
$blog_comments = [
];

/* `saanvi`.`blog_views` */
$blog_views = [
];

/* `saanvi`.`cache` */
$cache = [
];

/* `saanvi`.`cache_locks` */
$cache_locks = [
];

/* `saanvi`.`clients` */
$clients = [];

/* `saanvi`.`failed_jobs` */
$failed_jobs = [
];

/* `saanvi`.`faqs` */
$faqs = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 1,
        'question' => 'How do I book a cab?',
        'answer' => '<p>Fill the booking form on the home page or call or WhatsApp us. We confirm the details and fare before the trip.</p>',
        'is_active' => 1,
    ],
    [
        'id' => 2,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 1,
        'question' => 'Can I cancel or change my booking?',
        'answer' => '<p>Yes. Please tell us at least 6 hours before pickup to avoid a cancellation charge. See our cancellation policy for details.</p>',
        'is_active' => 1,
    ],
    [
        'id' => 3,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 2,
        'question' => 'Are the fares shown final?',
        'answer' => '<p>Fares shown are estimates for the route. Toll, state tax and parking may be extra, and the final fare is confirmed at booking.</p>',
        'is_active' => 1,
    ],
    [
        'id' => 4,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 2,
        'question' => 'How can I pay?',
        'answer' => '<p>You can pay the driver by cash or UPI at the end of the trip.</p>',
        'is_active' => 1,
    ],
    [
        'id' => 5,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 3,
        'question' => 'Are your drivers verified?',
        'answer' => '<p>Yes. All our drivers hold valid licences and are verified before joining Rocky Cab.</p>',
        'is_active' => 1,
    ],
    [
        'id' => 6,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'faq_category_id' => 3,
        'question' => 'Do you offer one-way drops?',
        'answer' => '<p>Yes. One-way drop fares are available on popular routes between Patna, Gaya, Ranchi and Varanasi.</p>',
        'is_active' => 1,
    ],
];

/* `saanvi`.`faq_categories` */
$faq_categories = [
    [
        'id' => 1,
        'title' => 'Booking',
        'is_active' => 1,
    ],
    [
        'id' => 2,
        'title' => 'Fares and Payment',
        'is_active' => 1,
    ],
    [
        'id' => 3,
        'title' => 'Trip and Safety',
        'is_active' => 1,
    ],
];

/* `saanvi`.`galleries` */
$galleries = [
];

/* `saanvi`.`important_links` */
$important_links = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'href' => '/privacy',
        'name' => 'Privacy Policy',
        'is_active' => 1,
    ],
    [
        'id' => 2,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'href' => '/tnc',
        'name' => 'Terms and Conditions',
        'is_active' => 1,
    ],
    [
        'id' => 3,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'href' => '/refund',
        'name' => 'Cancellation Policy',
        'is_active' => 1,
    ],
    [
        'id' => 4,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'href' => '/faq',
        'name' => 'FAQ',
        'is_active' => 1,
    ],
];

/* `saanvi`.`jobs` */
$jobs = [
];

/* `saanvi`.`job_batches` */
$job_batches = [
];

/* `saanvi`.`media` */
$media = [
];

/* `saanvi`.`media_external` */
$media_external = [];

/* `saanvi`.`media_internal` */
$media_internal = [];

/* `saanvi`.`migrations` */
$migrations = [
];

/* `saanvi`.`model_has_permissions` */
$model_has_permissions = [
];

/* `saanvi`.`model_has_roles` */
$model_has_roles = [
    ['role_id' => '1', 'model_type' => 'App\\Models\\Auth\\Admin', 'model_id' => '1'],
];

/* `saanvi`.`newsletters` */
$newsletters = [
];

/* `saanvi`.`notifications` */
$notifications = [
];

/* `saanvi`.`page_about` */
$page_about = [
    ['id' => '1', 'created_at' => '2025-12-22 14:31:44', 'updated_at' => '2026-01-14 19:33:50', 'para1' => '<h2>What is Lorem Ipsum?</h2>
<p><strong>Lorem Ipsum</strong>&nbsp;is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', 'para2' => '<h2>Why do we use it?</h2>
<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>', 'objective' => '<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text.</p>', 'mission' => '<p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>', 'vision' => '<p>There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text.</p>', 'founder_message' => '<p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.</p>'],
];

/* `saanvi`.`page_auth` */
$page_auth = [
    ['id' => '1', 'created_at' => null, 'updated_at' => null],
];

/* `saanvi`.`page_contact` */
$page_contact = [
    ['id' => '1', 'created_at' => '2025-12-22 14:31:44', 'updated_at' => '2025-12-22 14:31:44', 'form_heading1' => 'Lets talk about all things!', 'form_paragraph1' => 'Write to us or give us a call. We will reply to you as soon as possible. But yes, it can take up to 24 hours.', 'map_embad_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14017.914109416573!2d77.34703302383423!3d28.555389930658254!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce5ccaf6a0617%3A0x59318c70194d0a95!2sCANARA%20BANK%20-%20NOIDA%20SECTOR%2045!5e0!3m2!1sen!2sin!4v1679114987600!5m2!1sen!2sin', 'working_hour' => 'We are open from 9am — 5pm business days.'],
];

/* `saanvi`.`page_home` */
$page_home = [
    ['id' => '1', 'created_at' => '2025-12-22 14:31:44', 'updated_at' => '2025-12-22 14:44:21', 'banner_heading' => 'Book your Bihar cab with Rocky Cab', 'banner_description' => '<p>Outstation, airport and one-way trips with clear fares, clean cars and experienced drivers.</p>', 'why_us_heading' => 'Why travellers choose Rocky Cab', 'why_us_description' => '<p>Clean cars, verified drivers and fares agreed before you travel.</p>', 'about_heading' => 'Your trusted cab partner across Bihar', 'about_description' => '<p>Rocky Cab is a Patna-based taxi service for outstation trips, airport transfers and one-way drops across Bihar, Jharkhand and Uttar Pradesh. Every booking is handled by our own team, so you speak to a real person who confirms the fare, vehicle and pickup time before the trip.</p>
<ul>
	<li>Hatchbacks, sedans, SUVs and tempo travellers</li>
	<li>Experienced drivers who know the routes</li>
	<li>Fare confirmed upfront, no surprises later</li>
</ul>', 'why_us' => '1', 'testimonials' => '1', 'video' => '1', 'blogs' => '1', 'listings' => '1'],
];

/* `saanvi`.`page_privacy` */
$page_privacy = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'title' => 'Privacy Policy',
        'content' => '<h2>Information we collect</h2><p>When you send a booking enquiry we collect your name, phone number, trip details and any message you add. We use this only to confirm and serve your booking.</p><h2>Sharing</h2><p>We do not sell your data. Details are shared with the assigned driver only to complete your trip.</p><h2>Contact</h2><p>For questions about your data, call or email us using the details on the contact page.</p>',
    ],
];

/* `saanvi`.`page_refund` */
$page_refund = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'title' => 'Cancellation and Refund Policy',
        'content' => '<h2>Cancellation</h2><p>Cancel at least 6 hours before pickup for no charge. Later cancellations may attract a charge covering the driver\'s costs.</p><h2>Refunds</h2><p>Any advance paid is refunded within 5 working days for eligible cancellations.</p>',
    ],
];

/* `saanvi`.`page_tnc` */
$page_tnc = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'title' => 'Terms and Conditions',
        'content' => '<h2>Bookings</h2><p>A booking is confirmed once Rocky Cab confirms the fare and vehicle by phone or WhatsApp.</p><h2>Fares</h2><p>Fares shown on the website are estimates. Toll, state tax, parking and night halt charges may be extra.</p><h2>Passenger conduct</h2><p>Passengers must treat the vehicle and driver with care. Smoking and alcohol are not allowed in the vehicle.</p>',
    ],
];

/* `saanvi`.`partners` */
$partners = [
];

/* `saanvi`.`password_reset_tokens` */
$password_reset_tokens = [
];

/* `saanvi`.`permissions` */
$permissions = [
    ['id' => '1', 'name' => 'all rights', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '2', 'name' => 'user.create', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '3', 'name' => 'manage technician registration', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '4', 'name' => 'manage dealer registration', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '5', 'name' => 'manage distributor registration', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '6', 'name' => 'manage dealer returns', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '7', 'name' => 'manage distributor orders', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '8', 'name' => 'manage faulty products', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '9', 'name' => 'manage stock', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '10', 'name' => 'manage service requests', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
    ['id' => '11', 'name' => 'manage warranty', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
];

/* `saanvi`.`personal_access_tokens` */
$personal_access_tokens = [
];

/* `saanvi`.`products` */
$products = [
];

/* `saanvi`.`product_categories` */
$product_categories = [
];

/* `saanvi`.`product_enquiries` */
$product_enquiries = [
];

/* `saanvi`.`roles` */
$roles = [
    ['id' => '1', 'name' => 'Super Admin', 'guard_name' => 'admin', 'created_at' => '2026-08-17 12:17:11', 'updated_at' => '2026-08-17 12:17:11'],
];

/* `saanvi`.`role_has_permissions` */
$role_has_permissions = [
    ['permission_id' => '1', 'role_id' => '1'],
];

/* `saanvi`.`services` */
$services = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'created_by' => null,
        'title' => 'Outstation Cabs',
        'slug' => 'outstation-cabs',
        'category' => 'Outstation',
        'tags' => 'cab,bihar',
        'short_description' => 'Comfortable intercity travel across Bihar and nearby states.',
        'long_description1' => '<p>Comfortable intercity travel across Bihar and nearby states. Book with Rocky Cab for clear fares and experienced drivers.</p>',
        'long_description2' => null,
        'long_description3' => null,
        'sort_order' => 0,
        'is_active' => 1,
    ],
    [
        'id' => 2,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'created_by' => null,
        'title' => 'Airport Transfers',
        'slug' => 'airport-transfers',
        'category' => 'Airport',
        'tags' => 'cab,bihar',
        'short_description' => 'Timely pickup and drop at Patna airport and railway stations.',
        'long_description1' => '<p>Timely pickup and drop at Patna airport and railway stations. Book with Rocky Cab for clear fares and experienced drivers.</p>',
        'long_description2' => null,
        'long_description3' => null,
        'sort_order' => 1,
        'is_active' => 1,
    ],
    [
        'id' => 3,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'created_by' => null,
        'title' => 'One-Way Drop',
        'slug' => 'one-way-drop',
        'category' => 'One way',
        'tags' => 'cab,bihar',
        'short_description' => 'Pay only for one side on popular routes.',
        'long_description1' => '<p>Pay only for one side on popular routes. Book with Rocky Cab for clear fares and experienced drivers.</p>',
        'long_description2' => null,
        'long_description3' => null,
        'sort_order' => 2,
        'is_active' => 1,
    ],
    [
        'id' => 4,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'created_by' => null,
        'title' => 'Round Trip Hire',
        'slug' => 'round-trip-hire',
        'category' => 'Round trip',
        'tags' => 'cab,bihar',
        'short_description' => 'Return journeys with a driver waiting for you.',
        'long_description1' => '<p>Return journeys with a driver waiting for you. Book with Rocky Cab for clear fares and experienced drivers.</p>',
        'long_description2' => null,
        'long_description3' => null,
        'sort_order' => 3,
        'is_active' => 1,
    ],
    [
        'id' => 5,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'created_by' => null,
        'title' => 'Event and Wedding Hire',
        'slug' => 'event-and-wedding-hire',
        'category' => 'Events',
        'tags' => 'cab,bihar',
        'short_description' => 'Cars and tempo travellers for weddings and group events.',
        'long_description1' => '<p>Cars and tempo travellers for weddings and group events. Book with Rocky Cab for clear fares and experienced drivers.</p>',
        'long_description2' => null,
        'long_description3' => null,
        'sort_order' => 4,
        'is_active' => 1,
    ],
];

/* `saanvi`.`sessions` */
$sessions = [
];

/* `saanvi`.`settings` */
$settings = [
    [
        'id' => 1,
        'app_name' => 'Rocky Cab',
        'title' => 'Rocky Cab - Outstation and Airport Cab Service in Bihar',
        'address' => 'Patna, Bihar',
        'detailed_address' => 'Rocky Cab, Patna, Bihar, India',
        'email' => 'booking@rockycab.in',
        'phone' => '9876543210',
        'phone2' => '9876543211',
        'short_description' => 'Reliable outstation, airport and one-way cab service across Bihar with clear fares and experienced drivers.',
        'facebook' => 'https://www.facebook.com/rockycab',
        'instagram' => 'https://www.instagram.com/rockycab',
        'linkedin' => null,
        'twitter' => null,
        'youtube' => null,
        'google_map' => null,
        'whatsapp' => '9876543210',
        'working_hours' => 'Open 24 hours, 7 days a week',
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
    ],
];

/* `saanvi`.`states` */
$states = [
    ['id' => '1', 'name' => 'Jammu and Kashmir', 'gst_state_code' => '01', 'gst_state_short_name' => 'JK'],
    ['id' => '2', 'name' => 'Himachal Pradesh', 'gst_state_code' => '02', 'gst_state_short_name' => 'HP'],
    ['id' => '3', 'name' => 'Punjab', 'gst_state_code' => '03', 'gst_state_short_name' => 'PB'],
    ['id' => '4', 'name' => 'Chandigarh', 'gst_state_code' => '04', 'gst_state_short_name' => 'CH'],
    ['id' => '5', 'name' => 'Uttarakhand', 'gst_state_code' => '05', 'gst_state_short_name' => 'UA'],
    ['id' => '6', 'name' => 'Haryana', 'gst_state_code' => '06', 'gst_state_short_name' => 'HR'],
    ['id' => '7', 'name' => 'Delhi', 'gst_state_code' => '07', 'gst_state_short_name' => 'DL'],
    ['id' => '8', 'name' => 'Rajasthan', 'gst_state_code' => '08', 'gst_state_short_name' => 'RJ'],
    ['id' => '9', 'name' => 'Uttar Pradesh', 'gst_state_code' => '09', 'gst_state_short_name' => 'UP'],
    ['id' => '10', 'name' => 'Bihar', 'gst_state_code' => '10', 'gst_state_short_name' => 'BR'],
    ['id' => '11', 'name' => 'Sikkim', 'gst_state_code' => '11', 'gst_state_short_name' => 'SK'],
    ['id' => '12', 'name' => 'Arunachal Pradesh', 'gst_state_code' => '12', 'gst_state_short_name' => 'AP'],
    ['id' => '13', 'name' => 'Nagaland', 'gst_state_code' => '13', 'gst_state_short_name' => 'NL'],
    ['id' => '14', 'name' => 'Manipur', 'gst_state_code' => '14', 'gst_state_short_name' => 'MN'],
    ['id' => '15', 'name' => 'Mizoram', 'gst_state_code' => '15', 'gst_state_short_name' => 'MZ'],
    ['id' => '16', 'name' => 'Tripura', 'gst_state_code' => '16', 'gst_state_short_name' => 'TR'],
    ['id' => '17', 'name' => 'Meghalaya', 'gst_state_code' => '17', 'gst_state_short_name' => 'ML'],
    ['id' => '18', 'name' => 'Assam', 'gst_state_code' => '18', 'gst_state_short_name' => 'AS'],
    ['id' => '19', 'name' => 'West Bengal', 'gst_state_code' => '19', 'gst_state_short_name' => 'WB'],
    ['id' => '20', 'name' => 'Jharkhand', 'gst_state_code' => '20', 'gst_state_short_name' => 'JH'],
    ['id' => '21', 'name' => 'Odisha', 'gst_state_code' => '21', 'gst_state_short_name' => 'OR'],
    ['id' => '22', 'name' => 'Chattisgarh', 'gst_state_code' => '22', 'gst_state_short_name' => 'CT'],
    ['id' => '23', 'name' => 'Madhya Pradesh', 'gst_state_code' => '23', 'gst_state_short_name' => 'MP'],
    ['id' => '24', 'name' => 'Gujarat', 'gst_state_code' => '24', 'gst_state_short_name' => 'GJ'],
    ['id' => '25', 'name' => 'Daman & Diu', 'gst_state_code' => '25', 'gst_state_short_name' => 'DD'],
    ['id' => '26', 'name' => 'Dadra & Nagar Haveli', 'gst_state_code' => '26', 'gst_state_short_name' => 'DN'],
    ['id' => '27', 'name' => 'Maharashtra', 'gst_state_code' => '27', 'gst_state_short_name' => 'MH'],
    ['id' => '28', 'name' => 'Andhra Pradesh', 'gst_state_code' => '28', 'gst_state_short_name' => 'AP'],
    ['id' => '29', 'name' => 'Karnataka', 'gst_state_code' => '29', 'gst_state_short_name' => 'KA'],
    ['id' => '30', 'name' => 'Goa', 'gst_state_code' => '30', 'gst_state_short_name' => 'GA'],
    ['id' => '31', 'name' => 'Lakshadweep', 'gst_state_code' => '31', 'gst_state_short_name' => 'LD'],
    ['id' => '32', 'name' => 'Kerala', 'gst_state_code' => '32', 'gst_state_short_name' => 'KL'],
    ['id' => '33', 'name' => 'Tamil Nadu', 'gst_state_code' => '33', 'gst_state_short_name' => 'TN'],
    ['id' => '34', 'name' => 'Puducherry', 'gst_state_code' => '34', 'gst_state_short_name' => 'PY'],
    ['id' => '35', 'name' => 'Andaman & Nicobar Islands', 'gst_state_code' => '35', 'gst_state_short_name' => 'AN'],
    ['id' => '36', 'name' => 'Telangana', 'gst_state_code' => '36', 'gst_state_short_name' => 'TL'],
    ['id' => '37', 'name' => 'Hyderabad GST Commissionerate', 'gst_state_code' => '37', 'gst_state_short_name' => 'AD'],
    ['id' => '38', 'name' => 'Kurnool GST Commissionerate', 'gst_state_code' => '38', 'gst_state_short_name' => 'LA'],
];

/* `saanvi`.`team` */
$team = [
];

/* `saanvi`.`testimonials` */
$testimonials = [
    [
        'id' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'name' => 'Rakesh Kumar',
        'designation' => 'Business traveller',
        'organisation' => 'Patna',
        'message' => 'Booked a Patna to Ranchi cab for a meeting. Driver was on time and the fare matched the quote.',
        'is_active' => 1,
    ],
    [
        'id' => 2,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'name' => 'Sunita Devi',
        'designation' => 'Homemaker',
        'organisation' => 'Gaya',
        'message' => 'Travelled to Varanasi with family in the Ertiga. Clean car and a careful driver.',
        'is_active' => 1,
    ],
    [
        'id' => 3,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
        'name' => 'Amit Sharma',
        'designation' => 'Software engineer',
        'organisation' => 'Muzaffarpur',
        'message' => 'Used Rocky Cab for airport drop at Patna. Smooth ride and polite driver.',
        'is_active' => 1,
    ],
];

/* `saanvi`.`users` */
$users = [
];

/* `saanvi`.`user_queries` */
$user_queries = [
];

/* `saanvi`.`user_query_statuses` */
$user_query_statuses = [
    ['id' => '1', 'name' => 'Unread'],
    ['id' => '2', 'name' => 'Viewed'],
    ['id' => '3', 'name' => 'Spam'],
    ['id' => '4', 'name' => 'Responded'],
    ['id' => '5', 'name' => 'Closed'],
];
$projects = [];

$marquees = [];

/* `hero_sliders` */
$hero_sliders = [
    [
        'id' => 1,
        'badge_text' => 'Trusted cab service in Bihar',
        'heading' => 'Book your Bihar cab with Rocky Cab',
        'description' => 'Outstation, airport and one-way trips with clear fares, clean cars and experienced drivers.',
        'heading_color' => '#1e293b',
        'description_color' => '#475569',
        'badge_color' => '#1e40af',
        'badge_bg_color' => '#eff6ff',
        'button1_text' => 'Book a Cab',
        'button1_url' => '/#booking',
        'button1_style' => 'filled',
        'button1_target' => '_self',
        'button2_text' => 'View Fares',
        'button2_url' => '/fares',
        'button2_style' => 'outline',
        'button2_target' => '_self',
        'text_position_x' => 'left',
        'text_position_y' => 'center',
        'text_width' => '50',
        'text_offset_x' => null,
        'text_offset_y' => null,
        'text_alignment' => 'left',
        'buttons_position' => 'below_text',
        'buttons_offset_x' => null,
        'buttons_offset_y' => null,
        'foreground_position_x' => 'right',
        'foreground_position_y' => 'center',
        'foreground_width' => '40',
        'foreground_offset_x' => null,
        'foreground_offset_y' => null,
        'overlay_color' => null,
        'overlay_opacity' => 0,
        'features_json' => null,
        'sort_order' => 0,
        'is_active' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
    ],
    [
        'id' => 2,
        'badge_text' => 'Airport transfers',
        'heading' => 'On-time airport pickup and drop',
        'description' => 'Patna airport transfers with flight tracking and no hidden charges.',
        'heading_color' => '#1e293b',
        'description_color' => '#475569',
        'badge_color' => '#1e40af',
        'badge_bg_color' => '#eff6ff',
        'button1_text' => 'Book Airport Cab',
        'button1_url' => '/#booking',
        'button1_style' => 'filled',
        'button1_target' => '_self',
        'button2_text' => 'Our Fleet',
        'button2_url' => '/fleet',
        'button2_style' => 'outline',
        'button2_target' => '_self',
        'text_position_x' => 'left',
        'text_position_y' => 'center',
        'text_width' => '50',
        'text_offset_x' => null,
        'text_offset_y' => null,
        'text_alignment' => 'left',
        'buttons_position' => 'below_text',
        'buttons_offset_x' => null,
        'buttons_offset_y' => null,
        'foreground_position_x' => 'right',
        'foreground_position_y' => 'center',
        'foreground_width' => '40',
        'foreground_offset_x' => null,
        'foreground_offset_y' => null,
        'overlay_color' => null,
        'overlay_opacity' => 0,
        'features_json' => null,
        'sort_order' => 1,
        'is_active' => 1,
        'created_at' => '2026-01-01 00:00:00',
        'updated_at' => '2026-01-01 00:00:00',
    ],
];

// ─── Pricing seed data (declared above the include) ──────────────────────────

$pricing_categories = [];

$pricing_sub_categories = [];

$pricing_plans = [];

$pricing_orders = [];
