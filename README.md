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

## GitHub Pages production deployment

GitHub Pages cannot run PHP or MySQL. This repository includes a static GitHub Pages build in `static/`. The deployment workflow copies only the public assets and static pages, so PHP, admin, database configuration and credentials are never published.

1. Push the `main` branch to `https://github.com/olu-cheranda/Atelier-Cherinet-Lemma.github.io`.
2. In GitHub, open **Settings → Pages** and select **GitHub Actions** as the source.
3. Open **Actions**, select **Deploy static portfolio to GitHub Pages**, and run it from `main`.
4. Open the Pages URL shown by the workflow.

The workflow publishes `static/index.html`, `static/about.html`, `static/projects.html`, `static/project-details.html`, `static/services.html`, `static/contact.html`, `static/404.html`, `sitemap.xml`, `robots.txt`, and copied public assets. The contact form opens a prefilled WhatsApp message, so no server-side form handler is needed.

The current repository name produces the project Pages URL:

`https://olu-cheranda.github.io/Atelier-Cherinet-Lemma.github.io/`

The root URL `https://olu-cheranda.github.io/` requires a separate repository named exactly `olu-cheranda.github.io`. A project repository cannot publish to the account root URL.

## Security audit

The repository's earlier `db.php` contained a live database password. Rotate that database password immediately, remove the file from Git history, and use environment variables or an ignored local configuration file. This project now uses `DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASS`, and `DB_NAME`; local development can use the ignored `config/db.local.php`.

GitHub Pages publishes only the `static` directory. PHP, admin, database configuration, uploads management, and authentication are not executed by GitHub Pages.

## Host the PHP admin on a PHP server

The PHP/MySQL application remains available for local CMS/admin use. GitHub Pages only publishes the static portfolio.

1. Keep the PHP source in a private repository or a separate PHP-capable server.
2. Keep `config/db.php` and `config/db.local.php` out of Git. Both are listed in `.gitignore`.
3. Create the database on the PHP host and import `database/schema.sql`.
4. Upload the project files to the host's `public_html` directory.
5. Create `config/db.php` on the host using `config/db.example.php` as a template.
6. Set `BASE_URL` to the live HTTPS domain and set `DEBUG` to `false`.
7. Set `.htaccess` `RewriteBase /` for a domain-root installation.
8. Open `/admin/setup.php`, create the admin, and delete `admin/setup.php` from the server.

The admin dashboard updates the live MySQL database and uploaded files. It does not automatically commit changes to GitHub. Back up the database and `uploads` directory separately.