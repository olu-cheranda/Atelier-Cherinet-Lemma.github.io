# ATELIER CHERINET LEMA: Portfolio Website

Art · Architecture · Visual Design. *Where Creativity Takes Form.*

A responsive portfolio with a public site and an admin CMS.

**Stack:** HTML5, CSS3, vanilla JavaScript, PHP 8, MySQL.

## Features
- Home, About, Projects (category filter, lightbox, previous/next), Services, Contact
- Contact form with spam protection, plus a WhatsApp button
- Admin: projects, gallery images, categories, services, messages, settings, PDF portfolio
- SEO: sitemap, canonical links, social sharing previews

## Run locally
1. Install XAMPP and start Apache and MySQL.
2. Put this folder in `C:\xampp\htdocs\Cherinet-Lema-Portfolio`.
3. In phpMyAdmin, import `database/schema.sql`.
4. Copy `config/db.example.php` to `config/db.php` and fill in your local database values.
5. Check `BASE_URL` in `config/config.php`.
6. Open `http://localhost/Cherinet-Lema-Portfolio/`.
7. Create the admin at `/admin/setup.php`, then delete that file from the project.

If you already have an older database, run `database/migrations/20261218_international_portfolio.sql` instead of creating a fresh database.

## Host the public portfolio on GitHub Pages

GitHub Pages cannot run PHP or MySQL. This repository includes a static GitHub Pages build in `static/`. The deployment workflow copies only the public assets and static pages, so PHP, admin, database configuration and credentials are never published.

1. Create a public GitHub repository and push the `main` branch. (A private repository also works on GitHub plans that include private Pages.)
2. In GitHub, open **Settings → Pages** and select **GitHub Actions** as the source.
3. Push to `main` or run the **Deploy static portfolio to GitHub Pages** workflow.
4. Open the Pages URL shown by the workflow.

The workflow publishes `static/index.html`, `static/about.html`, `static/projects.html`, `static/services.html`, `static/contact.html`, `static/404.html`, `sitemap.xml`, `robots.txt`, and copied public assets. The contact form opens a prefilled WhatsApp message, so no server-side form handler is needed.

To use the existing custom domain, configure DNS for `ateliercherinetlema.com` and add that domain in **Settings → Pages**. The static files currently use that domain in canonical URLs and the sitemap.

## Host the PHP admin on a PHP server

The PHP/MySQL application remains available for local CMS/admin use. GitHub Pages only publishes the static portfolio.

1. Create a private GitHub repository for the PHP source.
2. Keep `config/db.php` out of Git. It is listed in `.gitignore`.
3. Create the database on the PHP host and import `database/schema.sql`.
4. Upload the project files to the host's `public_html` directory.
5. Create `config/db.php` on the host using `config/db.example.php` as a template.
6. Set `BASE_URL` to the live HTTPS domain and set `DEBUG` to `false`.
7. Set `.htaccess` `RewriteBase /` for a domain-root installation.
8. Open `/admin/setup.php`, create the admin, and delete `admin/setup.php` from the server.

The admin dashboard updates the live MySQL database and uploaded files. It does not automatically commit changes to GitHub. Back up the database and `uploads` directory separately.