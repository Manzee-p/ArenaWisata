# Arena Wisata Theme

Custom WordPress theme for the Arena Wisata Mandiri Fullstack Website Developer assignment. The repository root is the theme directory. Its visual direction follows the supplied Fresh Consultant references, including the training catalog, training detail, and registration flow.

## Features

- Responsive home, training catalog, training detail, registration, contact, article, and activity pages.
- WordPress menus, featured images, custom post types for training and activity, and a training category taxonomy.
- Catalog search and filters for category, method, certification, location, and sorting.
- Training detail sections for curriculum, requirements, facilities, method, schedule, and related programs.
- Registration and contact forms with server-side validation, nonce checks, sanitization, database storage for inquiries, and SweetAlert2 feedback.
- Mobile navigation, reduced-motion support, hover transitions, and scroll reveal animations.

## Technology

WordPress, PHP, HTML5, CSS3, vanilla JavaScript, and MySQL/MariaDB. No frontend framework is used.

## Installation

This repository contains the theme only. It does not include WordPress core, the site database, or Media Library uploads. The GitHub ZIP can be installed on an existing WordPress site.

### Install from GitHub ZIP

1. Open [the ArenaWisata GitHub repository](https://github.com/Manzee-p/ArenaWisata) and choose **Code → Download ZIP**.
2. Sign in to the WordPress dashboard and open **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose the downloaded ZIP, select **Install Now**, then **Activate** the **Arena Wisata Theme**.
4. If WordPress cannot read the ZIP, extract it and copy the theme folder containing `style.css` into `wp-content/themes/arena-wisata-theme`.
5. Save **Settings → Permalinks** once to refresh WordPress routes.

### Install from a local clone

1. Set up a WordPress site with a database using Laragon or another compatible local server.
2. Clone this repository directly into `wp-content/themes/arena-wisata-theme`:
   `git clone https://github.com/Manzee-p/ArenaWisata.git wp-content/themes/arena-wisata-theme`
3. Keep `wp-config.php` in the WordPress root. Create it from `wp-config-sample.php` and enter your local database settings. Never add it to this repository.
4. In **Appearance → Themes**, activate **Arena Wisata Theme**.
5. Save **Settings → Permalinks** once to refresh WordPress routes.
6. Create pages with the slugs `artikel`, `aktivitas`, `kontak`, and `pendaftaran`. Choose the **Kontak** and **Pendaftaran Pelatihan** templates where available.
7. Assign menus under **Appearance → Menus**. A primary navigation fallback is available when no menu is assigned.
8. Configure company details and social links in **Appearance → Customize → Informasi perusahaan Arena Wisata**.

## Managing content

### Training

1. Open **Pelatihan → Tambah pelatihan**.
2. Add the title, description, category, and featured image.
3. Complete **Informasi pelatihan** for method, location, dates, and certification.
4. Enter curriculum, requirements, facilities, methods, and schedule rows. Start curriculum groups with `# Nama Kelompok`; schedule rows use `Tanggal | Tempat | Kota`.
5. Publish the post. It appears in the catalog and has its own detail page.

### Activities and articles

Create activities under **Aktivitas** and add a featured image when available. Create articles as regular WordPress posts; they appear on the page with the `artikel` slug.

### Forms

- Contact inquiries are stored under **Pesan Masuk** in the dashboard.
- Training registration is sent to the administration email in **Settings → General** with `wp_mail()`.
- Configure SMTP for dependable email delivery. A successful local `wp_mail()` result confirms handoff, not arrival in the inbox.

## AI assistance and my contribution

### Work assisted by AI

AI helped draft and revise the theme's PHP templates, WordPress hooks and custom content types, form validation and storage, CSS, JavaScript interactions, responsive layouts, animations, and some page copy. AI also helped diagnose and fix issues identified during review, including navigation, card layout, form feedback, and detail-page scrolling.

### My work

I provided the assignment requirements and design references, chose which parts of the reference images to follow, and decided how the pages and navigation should behave. I reviewed the site in the local WordPress browser, tried the forms and navigation, identified visual and functional problems, and reported them with screenshots and specific corrections. I directed the revisions and checked the results. I will distinguish AI-generated code from my own decisions and testing when explaining the project.

The logo, certification marks, and training photographs in `assets/images/` were cropped from the supplied design references with permission.

## Verification

- PHP syntax checked for all theme templates and `functions.php`.
- JavaScript syntax checked for `assets/js/main.js` and `assets/js/forms.js`.
- Local homepage, catalog, training detail, activity, contact, article, and registration routes returned HTTP 200.
- The home hero was visually reviewed at 630 px. Verify the remaining target viewport sizes and test email delivery in the final review environment.
