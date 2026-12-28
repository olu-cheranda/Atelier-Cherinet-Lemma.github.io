# Portfolio Technical Audit and Repair Report

## Executive summary

The public website is a PHP/MySQL application. GitHub Pages cannot execute PHP or MySQL. The repository's static HTML also referenced asset paths that did not exist in the GitHub repository, which caused the page to appear as unstyled HTML.

The local project now has a separate static production directory and a GitHub Actions workflow that publishes only public static files. The PHP/MySQL application remains separate for backend-capable hosting.

## Project structure inspected

- Public PHP pages: `index.php`, `about.php`, `projects.php`, `project-details.php`, `services.php`, `contact.php`, `404.php`, `sitemap.php`.
- PHP includes/configuration: `includes/`, `config/`.
- Admin/CMS: `admin/`.
- Database schema/migrations: `database/`.
- Frontend: `assets/css/style.css`, `assets/js/main.js`, `assets/images/favicon.svg`.
- Uploaded public media: `uploads/`.
- Static production pages: `static/`.
- Deployment workflow: `.github/workflows/pages.yml`.

The project has no Composer dependencies.

## Root cause of the unstyled GitHub Pages page

The GitHub repository's static HTML referenced:

- `assets/css/style.css`
- `assets/js/main.js`
- `assets/images/favicon.svg`
- `uploads/...`

The repository's branch contained those files at the repository root instead:

- `style.css`
- `main.js`
- `favicon.svg`
- `hero-*.webp`
- `selected-work-landmark.webp`
- `cherinet-lema-profile.png`

The static HTML therefore received 404 responses for CSS, JavaScript, favicon, and images.

The local `static/` directory has been made self-contained with the required `assets/` and `uploads/` structure. The GitHub Actions workflow copies only the required public files into that structure.

## Problems found and repaired

### Static frontend

- Added static project-detail behavior with five existing projects.
- Connected project cards and selected-work cards to project details.
- Added static project filters and category query handling.
- Added static WhatsApp inquiry behavior for the contact form.
- Added 404, sitemap, robots, and `.nojekyll`.
- Updated canonical and sitemap URLs to the project Pages URL.
- Added image dimensions for layout stability.
- Removed unused PNG copies and admin CSS from the static publish directory.
- Added required-file checks to the deployment workflow.

### PHP/MySQL application

- PHP syntax passed for every PHP file.
- PHP diagnostics passed for the main page, contact page, database configuration, and shared functions.
- PHP 8.6 is available in the current workspace.
- The original PHP/MySQL application remains available for local or PHP-capable hosting.

### Security

- The earlier GitHub repository `db.php` contained a live database password.
- The database password must be changed immediately.
- The password-bearing file must be removed from Git history, not only from the latest commit.
- Local database configuration now uses environment variables and an ignored `config/db.local.php`.
- `config/db.php` and `config/db.local.php` are ignored by Git.
- GitHub Pages publishes only `static/`; PHP, admin, database configuration, and authentication files are excluded.

### Deployment URL mismatch

The repository `olu-cheranda/Atelier-Cherinet-Lemma.github.io` is a project repository. GitHub Pages therefore publishes at:

`https://olu-cheranda.github.io/Atelier-Cherinet-Lemma.github.io/`

The root URL `https://olu-cheranda.github.io/` requires a repository named exactly `olu-cheranda.github.io`. The current project repository cannot publish to the account root URL.

## PHP/MySQL features requiring separate hosting

GitHub Pages cannot execute:

- Admin authentication and password reset.
- Project/category/service/settings CRUD.
- Uploaded project and site images.
- Contact message database storage.
- Dynamic project details and galleries.
- Database-backed sitemap generation.
- Analytics settings and server-side settings lookup.

Use a PHP/MySQL host for these features. The static contact page intentionally sends an inquiry through WhatsApp instead of pretending that a server-side form is active.

## Verification performed

- Every PHP file passed `php -l`.
- Static HTML links were checked for missing local files.
- Sitemap XML parsed successfully.
- Required CSS, JavaScript, images, and project-detail files were checked.
- Static homepage, About, Projects, Project Details, Services, Contact, CSS, JavaScript, and WebP image returned HTTP 200 from a local static server.
- JavaScript syntax passed for `assets/js/main.js` and the project-detail inline script.
- The original PHP application returned HTTP 200 after the database configuration was restored.

## Deployment

1. Push the `main` branch to `olu-cheranda/Atelier-Cherinet-Lemma.github.io`.
2. In GitHub, open **Settings → Pages**.
3. Set **Source** to **GitHub Actions**.
4. Open **Actions**, select **Deploy static portfolio to GitHub Pages**, and run it from `main`.
5. Open the project Pages URL shown by the workflow.

The workflow is `.github/workflows/pages.yml`. It rebuilds `static/assets` and `static/uploads`, verifies required files, uploads the static artifact, and deploys it.
