# Requirements Document

## Introduction

Rocky Cab provides intercity cab service in Bihar. This feature delivers the public website for Rocky Cab on top of the existing Laravel application with laravel-basekit installed. The website lets visitors learn about Rocky Cab, browse routes and vehicles, see indicative fares, and send a cab booking enquiry through a form, a phone call, or WhatsApp. Staff manage all content and incoming enquiries from the existing admin panel.

Current project state (inspected):

- Enabled features in `config/features.php`: common, webpages, auth, dashboard, blog, service, pricing. Disabled: project, product.
- Existing public pages: home, about, contact, FAQ, privacy, terms, refund, download-app, blog, services, pricing. Existing home sections: hero, about, stats, features, services, clients, projects, team, testimonials, newsletter, appointment, why_us, marquee.
- Existing models: Webpages (Faq, FaqCategory, Gallery, HeroSlider, Marquee, Team, Testimonial, UserQuery, PageHome, PageAbout, PageContact and others), Service, Blog, Pricing (PricingCategory, PricingSubCategory, PricingPlan, PricingOrder).
- The Pricing feature models subscription plans with checkout, which does not match per-kilometre or per-route cab fares.
- `.env.example` still uses `APP_NAME=Laravel`.
- All new UI must follow the version-switcher approach (a `v1` Blade file and a `v1` TSX file per page or section), keep Blade and TSX in sync, take all displayed content from the controller or config, and follow the UI, routing, menu, test and cross-feature isolation conventions of this workspace.

Assumptions to confirm during review:

- Fleet, Route_Fare and Booking_Enquiry are new data sets owned by one new feature (working name `cab`), because no existing feature models vehicles, route fares or ride enquiries. The Service feature is reused for the cab service types (outstation, airport transfer, one-way drop, round trip, wedding and event hire).
- The Pricing feature (plans and checkout) is not used for fares and is hidden from the public menu.
- Online payment is out of scope. Rocky Cab confirms bookings by phone or WhatsApp.
- The site is in English first. Hindi content is out of scope for this release.
- Visitors do not need an account to send a booking enquiry.

## Glossary

- **Website**: The public-facing Rocky Cab site rendered through Inertia React and Blade.
- **Admin_Panel**: The authenticated admin area used by Rocky Cab staff to manage content.
- **Visitor**: An unauthenticated person browsing the Website.
- **Staff**: An authenticated administrator using the Admin_Panel.
- **Route**: An intercity trip pair of a pickup city and a drop city in Bihar or to a nearby city (for example Patna to Gaya), with distance, estimated duration and a starting fare.
- **Vehicle**: A cab model offered by Rocky Cab (for example hatchback, sedan, SUV, tempo traveller), with seating capacity, luggage capacity, features, per-kilometre rate and image.
- **Fare_Estimate**: The indicative price shown for a Route and Vehicle pair, stored by Staff, not computed from live traffic or tolls.
- **Booking_Enquiry**: A request submitted by a Visitor containing name, phone, pickup city, drop city, travel date, travel time, trip type, Vehicle choice and optional message.
- **Business_Settings**: Admin-managed values for brand name, phone numbers, WhatsApp number, email, office address, working hours, social links and map location.
- **CTA_Bar**: The persistent call and WhatsApp action buttons shown on the Website.
- **Version_Switcher**: The system in `config/versionSwitcher.php` that selects a design variant of each page or section.
- **SEO_Metadata**: Page title, meta description, canonical URL, Open Graph tags and structured data of a page.
- **Notification_Pipeline**: The Event, Listener and Notification chain used to notify Staff.

## Requirements

### Requirement 1: Brand identity and business settings

**User Story:** As Staff, I want to set the Rocky Cab brand and contact details once, so that every page shows consistent and correct information.

#### Acceptance Criteria

1. THE Website SHALL display the name "Rocky Cab" as the application name in the header, footer, page titles and emails.
2. THE Admin_Panel SHALL provide editing of Business_Settings including brand name, logo, primary phone, secondary phone, WhatsApp number, email, office address, working hours, social media URLs and map location.
3. WHEN Staff saves Business_Settings, THE Website SHALL display the saved values on the next page load in the header, footer, contact page and CTA_Bar.
4. WHEN Staff saves a phone or WhatsApp number in an invalid format, THE Admin_Panel SHALL reject the value and show a validation message.
5. THE Website SHALL read all brand text, phone numbers and addresses from the controller or configuration and SHALL NOT hardcode them in Blade or TSX files.

### Requirement 2: Home page

**User Story:** As a Visitor, I want a home page that explains what Rocky Cab offers and lets me start a booking immediately, so that I can decide quickly.

#### Acceptance Criteria

1. WHEN a Visitor opens `/`, THE Website SHALL render a home page containing a hero section, a quick booking enquiry form, popular routes, fleet highlights, why-choose-us points, statistics, testimonials, FAQ highlights and a contact call-to-action.
2. THE Website SHALL render the hero section from Staff-managed hero slider entries, each with heading, subheading, image and button link.
3. THE Website SHALL render popular routes from Routes that Staff marked as featured.
4. THE Website SHALL render fleet highlights from Vehicles that Staff marked as featured.
5. WHERE a home section has no active content, THE Website SHALL omit that section from the page.
6. THE Website SHALL implement every home section as a versioned unit with a `v1` Blade file and a `v1` TSX file, selected through `config/versionSwitcher.php`.
7. THE Website SHALL produce the same section content from the same controller data for Blade and for Inertia React.

### Requirement 3: Quick booking enquiry from the home page

**User Story:** As a Visitor, I want to enter my trip details on the home page, so that I can request a cab without opening another page.

#### Acceptance Criteria

1. THE Website SHALL show a booking enquiry form on the home page with fields for name, phone, pickup city, drop city, travel date, travel time, trip type and Vehicle.
2. WHEN a Visitor submits the form with all required fields valid, THE Website SHALL store a Booking_Enquiry and show a confirmation message.
3. IF a required field is missing or invalid, THEN THE Website SHALL show a validation message next to that field and SHALL NOT store a Booking_Enquiry.
4. IF the travel date is earlier than the current date, THEN THE Website SHALL reject the submission with a date validation message.
5. THE Website SHALL accept only Indian mobile numbers of 10 digits, optionally prefixed with +91, in the phone field.
6. THE Website SHALL populate pickup city, drop city, trip type and Vehicle options from controller-provided data.
7. THE Website SHALL render the form with the shared form components for TSX and the shared form element components for Blade.

### Requirement 4: Routes catalogue

**User Story:** As a Visitor, I want to browse the intercity routes Rocky Cab serves, so that I can see distance, duration and starting fare for my trip.

#### Acceptance Criteria

1. WHEN a Visitor opens the routes page, THE Website SHALL list active Routes with pickup city, drop city, distance in kilometres, estimated duration and starting fare.
2. THE Website SHALL order Routes by Staff-defined sort order, then by newest identifier first.
3. WHEN a Visitor opens a Route detail page, THE Website SHALL show the Route description, the Fare_Estimate for each Vehicle, travel tips, related Routes and a booking enquiry form with the Route pre-selected.
4. WHEN a Visitor enters text in the route search field, THE Website SHALL return only Routes whose pickup city or drop city contains that text.
5. IF no Route matches the search text, THEN THE Website SHALL show an empty-state message with a link to the booking enquiry form.
6. THE Website SHALL give each Route a unique slug-based URL.
7. THE Website SHALL implement the routes index and the Route detail as versioned units with `v1` Blade and TSX files.
8. THE Website SHALL paginate the routes index using the pagination type configured in `config/versionSwitcher.php`.

### Requirement 5: Fleet and vehicles

**User Story:** As a Visitor, I want to see the cars Rocky Cab offers with capacity and rates, so that I can choose a suitable vehicle.

#### Acceptance Criteria

1. WHEN a Visitor opens the fleet page, THE Website SHALL list active Vehicles with image, name, category, seating capacity, luggage capacity, air-conditioning flag, per-kilometre rate and feature list.
2. WHEN a Visitor selects a Vehicle category filter, THE Website SHALL show only Vehicles of that category.
3. WHEN a Visitor opens a Vehicle detail page, THE Website SHALL show an image gallery, specifications, inclusions, exclusions and a booking enquiry form with the Vehicle pre-selected.
4. THE Admin_Panel SHALL provide create, edit, delete, activate and reorder actions for Vehicles.
5. THE Website SHALL implement the fleet index and the Vehicle detail as versioned units with `v1` Blade and TSX files.

### Requirement 6: Cab services

**User Story:** As a Visitor, I want to see the kinds of trips Rocky Cab offers, so that I can pick the right service.

#### Acceptance Criteria

1. THE Website SHALL present the cab service types (outstation, airport transfer, one-way drop, round trip, wedding and event hire) using the existing Service feature.
2. WHEN a Visitor opens a service detail page, THE Website SHALL show the service description, inclusions and a booking enquiry link.
3. THE Website SHALL keep the existing service index and detail version-switcher selections and apply Rocky Cab content to them.
4. THE Admin_Panel SHALL manage cab service content through the existing Service admin screens.

### Requirement 7: Fare and pricing information

**User Story:** As a Visitor, I want to see indicative fares, so that I can estimate my cost before enquiring.

#### Acceptance Criteria

1. THE Website SHALL provide a fares page listing per-kilometre rates per Vehicle and Fare_Estimate values for featured Routes.
2. THE Website SHALL display a disclaimer on every Fare_Estimate stating that tolls, parking, state entry tax and night charges may apply.
3. THE Website SHALL show fares in Indian rupees with the rupee symbol and thousands separators formatted by the backend.
4. WHEN Staff updates a Vehicle rate or a Fare_Estimate, THE Website SHALL show the updated value on the next page load.
5. THE Website SHALL hide the existing subscription pricing pages and checkout from the public menu and sitemap.
6. THE Website SHALL implement the fares page as a versioned unit with `v1` Blade and TSX files.

### Requirement 8: Booking enquiry management

**User Story:** As Staff, I want to see and process every booking enquiry, so that no customer request is missed.

#### Acceptance Criteria

1. WHEN a Booking_Enquiry is stored, THE Notification_Pipeline SHALL notify Staff through the database channel and, WHERE mail is enabled, the mail channel.
2. THE Admin_Panel SHALL list Booking_Enquiries newest first by identifier with name, phone, route, travel date, Vehicle, status and submission date.
3. THE Admin_Panel SHALL provide a Booking_Enquiry detail page showing all submitted fields.
4. WHEN Staff changes the status of a Booking_Enquiry to new, contacted, confirmed, completed or cancelled, THE Admin_Panel SHALL save the status and show a confirmation message.
5. WHEN Staff requests an export of Booking_Enquiries for a date range, THE Admin_Panel SHALL queue an Excel export using the project export conventions.
6. THE Website SHALL limit booking enquiry submissions to 5 per minute per IP address.
7. IF a Visitor exceeds the submission limit, THEN THE Website SHALL return a message asking the Visitor to try again later.
8. THE Website SHALL send notifications from a queued Notification class and SHALL NOT send them directly from the controller.

### Requirement 9: Call and WhatsApp call-to-actions

**User Story:** As a Visitor on a mobile phone, I want to call or message Rocky Cab with one tap, so that I can book without filling a form.

#### Acceptance Criteria

1. THE Website SHALL show a CTA_Bar with a call button and a WhatsApp button on every public page.
2. WHEN a Visitor taps the call button, THE Website SHALL open the phone dialer with the primary phone number from Business_Settings.
3. WHEN a Visitor taps the WhatsApp button, THE Website SHALL open a WhatsApp chat with the WhatsApp number from Business_Settings and a pre-filled greeting message.
4. WHEN a Visitor opens a Route or Vehicle detail page, THE Website SHALL include the Route or Vehicle name in the pre-filled WhatsApp message.
5. WHERE a Visitor uses a viewport narrower than 768 pixels, THE Website SHALL fix the CTA_Bar to the bottom of the screen.
6. THE Website SHALL apply `cursor-pointer` and design-token colours to all CTA_Bar elements.

### Requirement 10: About page

**User Story:** As a Visitor, I want to learn who runs Rocky Cab, so that I can trust the service.

#### Acceptance Criteria

1. WHEN a Visitor opens `/about`, THE Website SHALL show the Rocky Cab story, values, founder or team section and a booking call-to-action.
2. THE Admin_Panel SHALL manage About page content through the existing About page editor.
3. THE Website SHALL keep the existing about section version selections and render Rocky Cab content from the controller.

### Requirement 11: Contact page

**User Story:** As a Visitor, I want to find Rocky Cab's contact details and send a message, so that I can ask questions.

#### Acceptance Criteria

1. WHEN a Visitor opens `/contact`, THE Website SHALL show phone numbers, WhatsApp number, email, office address, working hours and a contact form.
2. WHEN a Visitor submits the contact form with valid fields, THE Website SHALL store the message as a user query and show a confirmation message.
3. IF a contact form field is invalid, THEN THE Website SHALL show a validation message and SHALL NOT store the message.
4. WHERE a map location is set in Business_Settings, THE Website SHALL show the map section of the contact page.
5. THE Website SHALL notify Staff of each new contact message through the Notification_Pipeline.

### Requirement 12: Testimonials and trust content

**User Story:** As a Visitor, I want to read what past customers said, so that I can trust Rocky Cab.

#### Acceptance Criteria

1. THE Website SHALL show active testimonials with customer name, city, rating and message on the home page.
2. THE Admin_Panel SHALL manage testimonials through the existing testimonial screens.
3. THE Website SHALL show trust points (verified drivers, clean cars, fixed fares, 24x7 support) on the home page from controller data.
4. WHERE gallery images exist, THE Website SHALL show a gallery page of Rocky Cab trips and vehicles.

### Requirement 13: FAQ

**User Story:** As a Visitor, I want answers to common questions, so that I do not need to call for basic information.

#### Acceptance Criteria

1. WHEN a Visitor opens `/faq`, THE Website SHALL list active FAQs grouped by FAQ category.
2. THE Admin_Panel SHALL manage FAQs and FAQ categories through the existing FAQ screens.
3. THE Website SHALL include FAQ structured data in the SEO_Metadata of the FAQ page.

### Requirement 14: Blog and travel guides

**User Story:** As a Visitor, I want travel articles about Bihar routes, so that I can plan my trip.

#### Acceptance Criteria

1. THE Website SHALL use the existing Blog feature to publish travel guides and route articles.
2. WHEN a Visitor opens the blog index, THE Website SHALL list active posts with the configured pagination type.
3. WHEN a Visitor opens a blog post, THE Website SHALL show the post content, related posts and a booking call-to-action.
4. THE Admin_Panel SHALL manage blog posts through the existing Blog admin screens.

### Requirement 15: Navigation and menus

**User Story:** As a Visitor, I want a clear menu, so that I can reach any page quickly.

#### Acceptance Criteria

1. THE Website SHALL show a guest header menu with Home, About, Routes, Fleet, Services, Fares, Blog, FAQ and Contact.
2. THE Website SHALL define each new menu item in both the TypeScript and the PHP menu data files and keep both in sync.
3. THE Admin_Panel SHALL show sidebar entries for Booking Enquiries, Routes, Vehicles and Business Settings in both the TypeScript and the PHP menu data files.
4. THE Website SHALL include the new feature in the guest-menu allowlist so the header links render.
5. THE Website SHALL show the same menu items in the footer quick links from controller data.

### Requirement 16: SEO and discoverability

**User Story:** As Staff, I want Rocky Cab pages to rank for intercity cab searches in Bihar, so that more customers find the Website.

#### Acceptance Criteria

1. THE Website SHALL set unique SEO_Metadata through the controller `seo()` helper on every public page.
2. THE Website SHALL include structured data of type LocalBusiness with name, phone, address and opening hours on the home and contact pages.
3. WHEN the sitemap is requested, THE Website SHALL list the home, about, contact, FAQ, routes, Route detail, fleet, Vehicle detail, fares, service and blog URLs.
4. THE Website SHALL include each active Route and Vehicle in the sitemap and exclude inactive ones.
5. THE Website SHALL generate Route page titles in the form "{pickup} to {drop} Cab Service | Rocky Cab".
6. THE Website SHALL set `APP_NAME` to "Rocky Cab" in `.env.example`.

### Requirement 17: Responsive design and performance

**User Story:** As a Visitor on a mobile phone, I want pages that load fast and fit my screen, so that I can book on a slow network.

#### Acceptance Criteria

1. THE Website SHALL render every public page without horizontal scrolling at viewport widths from 360 pixels to 1920 pixels.
2. THE Website SHALL lazy-load images below the first viewport.
3. THE Website SHALL wrap top-level page content in the shared container component and SHALL NOT hardcode page widths.
4. THE Website SHALL use only design-token colours, the `rounded-div` class for containers and the `rounded-button` class for buttons.
5. THE Website SHALL use `<p>` only for prose paragraphs.

### Requirement 18: Admin content management

**User Story:** As Staff, I want to manage routes, vehicles, fares and settings without a developer, so that I can keep the site current.

#### Acceptance Criteria

1. THE Admin_Panel SHALL provide index, create, edit, show and delete screens for Routes and Vehicles following the project index and form conventions.
2. THE Admin_Panel SHALL provide drag-and-drop reordering for Routes and Vehicles using a stored sort order.
3. WHEN Staff submits a Route or Vehicle form with invalid data, THE Admin_Panel SHALL show validation messages and SHALL NOT save the record.
4. THE Admin_Panel SHALL require confirmation before deleting a Route, Vehicle or Booking_Enquiry.
5. WHEN Staff uploads an image, THE Admin_Panel SHALL accept JPEG, PNG and WebP files up to 5 MB.
6. THE Website SHALL provide equivalent web and API routes for every new admin and public route.

### Requirement 19: Seed data and testing

**User Story:** As a developer, I want realistic seed data and automated tests, so that the site works after install and stays correct.

#### Acceptance Criteria

1. THE Website SHALL provide Testing and Production seeders for Routes, Vehicles, Fare_Estimates and Business_Settings with Bihar-specific sample content (for example Patna, Gaya, Bhagalpur, Muzaffarpur, Darbhanga, Purnia, Ranchi and Varanasi).
2. THE Website SHALL provide a feature test for the booking enquiry submit flow covering valid submission, missing fields, a past travel date and the rate limit.
3. THE Website SHALL provide feature tests for Route and Vehicle admin create, update and delete.
4. THE Website SHALL provide Dusk smoke tests that visit every new public and admin page and assert no JavaScript console errors.
5. THE Website SHALL provide API smoke tests for every new API route returning JSON without stack traces.
6. WHEN the new feature code is added, THE Website SHALL pass the cross-feature isolation test.

### Requirement 20: Legal pages and consent

**User Story:** As a Visitor, I want to read the privacy policy and terms, so that I know how my data is used.

#### Acceptance Criteria

1. THE Website SHALL show privacy, terms and refund (cancellation) pages with Rocky Cab content managed through the existing page editors.
2. THE Website SHALL show the existing consent notice according to its configured version.
3. THE Website SHALL link the privacy, terms and cancellation pages in the footer.
