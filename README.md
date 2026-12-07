# Arena Wisata Theme

Custom WordPress theme based on the three Fresh Consultant design references: training catalog, training detail, and a three-step registration form.

## Technology

- WordPress and PHP
- HTML5, CSS3, and vanilla JavaScript
- WordPress Media Library featured images
- WordPress custom post type and taxonomy for training content

## Main features

- Responsive header, mobile navigation, search panel, and shared footer.
- Training catalog with keyword search, category, method, certification, location, and sort filters.
- Training detail pages with metadata, modules, requirements, facilities, methods, schedule table, contact form, and related courses.
- Three-step registration form with browser validation and an email notification to the WordPress administration address.
- Company name, address, phone, email, and social profile URLs configurable in **Appearance → Customize → Informasi perusahaan Arena Wisata**.
- WordPress title support, menus, featured images, `wp_head()`, `wp_footer()`, and `wp_nav_menu()`.

## Theme structure

```text
arena-wisata-theme/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── front-page.php
├── archive-training.php
├── single-training.php
├── page.php
├── page-register.php
├── 404.php
├── template-parts/
│   └── training-card.php
└── assets/
    ├── css/main.css
    ├── js/main.js
    └── images/
```

## Installation and activation

1. Copy `arena-wisata-theme` into `wp-content/themes/`.
2. Open **Appearance → Themes** in WordPress and activate **Arena Wisata Theme**.
3. Open **Settings → Permalinks** and save once to refresh the custom training URLs.
4. Add a page titled **Pendaftaran** with slug `pendaftaran`, then choose the **Pendaftaran Pelatihan** page template. The detail-page buttons use this page and pass the selected course as `training_id`.
5. Assign the **Navigasi utama** and **Navigasi footer** menus at **Appearance → Menus**. The theme includes a small fallback menu when no primary menu is assigned.
6. Update company details and social links in **Appearance → Customize → Informasi perusahaan Arena Wisata**.

## Adding training content

1. Open **Pelatihan → Tambah pelatihan**.
2. Enter the title and description. The description appears under **Tentang Pelatihan**.
3. Set a featured image in the WordPress Media Library.
4. Add a category and fill **Informasi pelatihan**: method, location, dates, and certificate. Leave the certificate field blank for the **Non Sertifikasi** group.
5. Add modules, requirements, facilities, methods, and schedules one item per line. In the modules field, start groups with `# Nama Kelompok`. Schedule lines use `Tanggal | Tempat | Kota`.
6. Publish. The course appears in the catalog and gets its own detail page.

## Registration email

The registration form sends the submitted details to the WordPress **Administration Email Address** in **Settings → General** using `wp_mail()`. A success message appears only when WordPress reports the email as sent. Local development environments often need an SMTP plugin or a configured mail server for delivery; a successful `wp_mail()` result confirms handoff, not arrival in the inbox.

## AI assistance and your edits

AI assistance was used to build the initial theme structure, templates, styling, responsive states, WordPress content integration, form handling, and this documentation. No user modifications have been recorded yet. Review and adjust company details, training copy, images, and navigation before presenting the project as your own work. This README does not claim that you have completed changes that have not happened.

## Assets

The logo and two training photographs are crops from the supplied design reference images, used with the user's approval. Replace them with the original source files when available for better image quality and easier brand updates. Certification marks are also cropped from the supplied footer reference.
