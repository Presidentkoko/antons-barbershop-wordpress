# Anton Barbershop — Custom WordPress Theme

<p align="center">
  <strong>A cinematic, responsive WordPress experience for Anton Barbershop in Maasin City.</strong>
</p>

<p align="center">
  Custom PHP&nbsp;&nbsp;•&nbsp;&nbsp;Responsive CSS&nbsp;&nbsp;•&nbsp;&nbsp;Vanilla JavaScript&nbsp;&nbsp;•&nbsp;&nbsp;No page builder
</p>

![Anton Barbershop cinematic homepage](docs/screenshots/home-desktop.png)

## Website showcase

The visual system pairs an editorial serif with warm brass, charcoal, and paper tones. Business-owned haircut photography drives the cinematic hero, project gallery, and subtle parallax moments.

| Services | Projects / Gallery |
| --- | --- |
| ![Anton Barbershop services page](docs/screenshots/services-desktop.png) | ![Anton Barbershop project gallery](docs/screenshots/gallery-desktop.png) |

### Responsive mobile experience

<p align="center">
  <img src="docs/screenshots/home-mobile.png" width="360" alt="Anton Barbershop mobile homepage">
</p>

## Highlights

- Cinematic full-screen hero with elegant entrance motion
- Home, About, Services, Projects / Gallery, and Contact page templates
- Editable Services and Projects custom post types
- Customizer controls for homepage copy and all business details
- Responsive gallery with a keyboard-accessible lightbox
- Secure native contact form with nonce validation, sanitization, honeypot, and rate limiting
- Messenger booking CTA, map, phone, Facebook, and TikTok links
- LocalBusiness schema, Open Graph metadata, semantic landmarks, and accessible focus states
- Native lazy loading, compressed local imagery, and reduced-motion support
- Dependency-free front end—no jQuery, GSAP, or page builder required

A plugin-light theme built from the public business details and business-owned imagery on the Anton Barbershop Facebook page.

## Confirmed source content

- Business: Anton Barbershop
- Category: Barber shop
- Address: Bantug St. Tunga-Tunga (Pob), Maasin City, Southern Leyte 6600
- Phone: 0976 175 4212
- Published hours label: Always open
- Published walk-in haircut price: ₱150
- Booking method: Message the Facebook page for an appointment
- Walk-ins: Welcome
- Social links: Facebook and TikTok

No awards, statistics, clients, testimonials, or unsupported service claims are included. The four bundled images were downloaded from the business's Facebook page and should only be used while the site owner has the right to publish them.

## Requirements

- WordPress 6.2 or newer
- PHP 8.0 or newer
- A host configured to send WordPress email if the built-in contact form will be used

## Install

1. Upload `anton-barbershop.zip` in **Appearance → Themes → Add New → Upload Theme**.
2. Activate **Anton Barbershop**.
3. The theme creates the five requested pages—Home, About, Services, Projects / Gallery, and Contact—and assigns Home as the static front page when those pages do not already exist.
4. Go to **Settings → Permalinks** and click **Save Changes** once if custom project or service URLs return a 404.
5. Create a menu in **Appearance → Menus**, add the five pages, and assign it to **Primary navigation**. A working fallback menu is shown until this is done.

## Customize

### Homepage and business details

Open **Appearance → Customize**:

- **Anton: Homepage** controls the hero label, title, description, hero image, and homepage introduction.
- **Anton: Business details** controls phone, email, address, hours, price, Facebook, Messenger, and TikTok links.
- **Site Identity** controls the site title, tagline, favicon, and optional logo. Without a logo, the theme uses its typographic `A` monogram.

### Services

Open **Dashboard → Services**. Each service supports:

- title, full description, excerpt, and featured image;
- a price label;
- a short note such as “Walk-ins welcome”;
- ordering through the page-order field.

Until a service is added, the theme shows three conservative defaults based only on the Facebook page: Haircut, Appointment booking, and Walk-in service.

### Projects and gallery

Open **Dashboard → Projects**. Add a title, featured image, optional description, and style label. Featured images automatically appear in the responsive gallery and accessible lightbox.

Until projects are added, the gallery uses the bundled Facebook images. New WordPress projects replace the defaults.

### Page copy

The five page templates provide the core layout. Additional block-editor content entered on the About page appears in the About story section. Generic pages use the standard editor layout.

## Contact form and email

The Contact page uses a theme-native form with:

- nonce verification;
- input sanitization and email validation;
- a honeypot field;
- a short IP-hash rate limit;
- safe redirects and a configurable recipient.

Messages are sent to the email configured under **Appearance → Customize → Anton: Business details**. WordPress uses the server's `wp_mail()` function. If the host does not provide reliable transactional mail, configure SMTP at the hosting level or install one reputable SMTP plugin.

## Images and performance

- WordPress generates responsive image sizes for uploaded media.
- Below-the-fold images use native lazy loading and asynchronous decoding.
- The hero image is eager-loaded and high priority.
- Bundled source JPEGs are compressed and are not hot-linked to Facebook.
- Replace bundled images with properly licensed, optimized WebP/AVIF uploads whenever updated photography is available.
- Motion uses CSS and a small dependency-free JavaScript file; GSAP is intentionally not included.
- Animations and smooth scrolling turn off automatically when the visitor requests reduced motion.

## SEO and accessibility

- Semantic landmarks and headings
- Keyboard-accessible menu, contact form, CTAs, and gallery lightbox
- Visible focus styles and skip navigation
- Responsive layouts for phone, tablet, and desktop
- WordPress title support, meta description, Open Graph data, and LocalBusiness JSON-LD
- Readable contrast, descriptive image alternatives, reduced-motion handling, and print styles

If a full SEO plugin is installed, remove or disable the lightweight metadata functions in `inc/seo.php` to avoid duplicate Open Graph tags.

## File overview

- `front-page.php` — cinematic homepage
- `page-about.php`, `page-services.php`, `page-projects.php`, `page-contact.php` — required page templates
- `inc/content-types.php` — editable Services and Projects
- `inc/customizer.php` — editable homepage and contact content
- `inc/contact-form.php` — secure form processing
- `inc/seo.php` — lightweight metadata and schema
- `assets/css/main.css` — complete responsive design system
- `assets/js/main.js` — loader, menu, reveal, parallax, transitions, and lightbox

## Verification performed

- Live activation and route rendering in WordPress Playground using the current WordPress release and PHP 8.3
- HTTP 200 checks for Home, About, Services, Projects / Gallery, Contact, the main stylesheet, JavaScript, and bundled hero image
- REST API registration checks for the editable Service and Project content types
- Contact-form invalid-nonce and honeypot flows, without sending an external email
- PHP syntax lint across every theme PHP file
- JavaScript syntax validation
- Theme structure and required-template checks
- Static checks for navigation, form labels/nonces, reduced-motion support, lazy loading, metadata, custom content types, and responsive breakpoints
- Image format and dimension checks for all bundled business-owned images
