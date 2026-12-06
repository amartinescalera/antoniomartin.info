# Professional Portfolio for WordPress
<p>
    <img src="logo.png" alt="Project logo" width="140">
</p>

A lightweight, custom WordPress theme and companion plugin for a professional website, blog and continuously updated curriculum vitae.

![Version](https://img.shields.io/badge/version-1.0.0-blue) ![PHP](https://img.shields.io/badge/PHP-8.3-777BB4) ![Docker](https://img.shields.io/badge/Docker-Compose-2496ED)

**Live example:** [antoniomartin.info](https://www.antoniomartin.info/) · **Companion project:** [MyProfessionalProfile](https://github.com/amartinescalera/MyProfessionalProfile)

<!-- Optional: add a screenshot at docs/images/homepage.png -->
<p align="center">
    <img src="themes/antoniomartin/screenshot.png" alt="Project logo">
</p>

## Contents

- [Architecture](#architecture)
- [Local development](#local-development)
- [WordPress configuration](#wordpress-configuration)
- [Personalise your website](#personalise-your-website)
- [CV synchronisation](#cv-synchronisation)
- [Production deployment](#production-deployment)
- [Troubleshooting](#troubleshooting)
- [Backups and security](#backups-and-security)

## Architecture

The theme controls presentation; the plugin retrieves and validates profile data; a separate GitHub repository owns the CV. WordPress continues to manage pages, posts, media, tags and menus independently.

```mermaid
flowchart TD
  J[GitHub: data/resume.en.json] --> P[AM Professional Profile plugin]
  P --> C[Last valid profile in WordPress database]
  C --> T[Theme: am_profile filter]
  F[Bundled JSON fallback] --> T
  T --> W[Homepage and CV page]
  J --> A[GitHub Actions]
  A --> R[PDF / DOCX / HTML / Markdown release]
  R --> W
```

```text
.
├── compose.yaml
├── config/
│   ├── .htaccess
│   └── php.ini
├── themes/antoniomartin/
│   ├── style.css
│   ├── functions.php
│   ├── front-page.php
│   ├── page-cv.php
│   ├── page-about.php
│   ├── page-contact.php
│   ├── index.php / single.php / page.php
│   ├── header.php / footer.php
│   ├── inc/                 # Profile loader, fallback JSON, Customizer
│   ├── template-parts/      # Reusable homepage sections
│   └── assets/              # Images and navigation JavaScript
├── plugins/am-professional-profile/
│   └── am-professional-profile.php
└── .github/workflows/
    ├── deploy-theme.yml
    └── deploy-plugin.yml
```

Features include a custom header image, coloured WordPress tags, configurable contact links, latest posts, responsive navigation, printable CV and optional DOCX download. The theme includes basic homepage/CV metadata and homepage Person structured data, unless a recognised SEO plugin is active. It is a classic PHP theme, not a block theme.

## Local development

### Requirements

Git, Docker Engine/Desktop with Compose v2, and a browser. The supplied stack uses WordPress PHP 8.3 Apache, MariaDB 11.4, phpMyAdmin 5.2 and optional WP-CLI PHP 8.3. Production hosting must support PHP 8.3 for the plugin.

```bash
git clone https://github.com/YOUR-USER/YOUR-WORDPRESS-REPO.git
cd YOUR-WORDPRESS-REPO
```

Create `.env` locally (never commit it):

```dotenv
WORDPRESS_PORT=8080
PHPMYADMIN_PORT=8081
DB_NAME=wordpress
DB_USER=wordpress
DB_PASSWORD=replace_with_local_password
DB_ROOT_PASSWORD=replace_with_another_local_password
```

Ensure `config/.htaccess` and `config/php.ini` exist as files before starting Docker. Missing bind-mount sources can become directories. Start the stack:

```bash
docker compose up -d
docker compose ps
docker compose logs -f wordpress
docker compose logs --tail=100 mariadb
```

Open [WordPress](http://localhost:8080/) and complete its installation. [phpMyAdmin](http://localhost:8081/) uses the database credentials from `.env`. Both HTTP ports are bound to loopback; MariaDB is internal. These are development services, not a hardened public hosting stack.

Named volumes `wordpress_data` and `database_data` persist WordPress and MariaDB. Theme/plugin directories and `.htaccess` are bind-mounted into WordPress and WP-CLI, so source edits are visible without rebuilding images. `php.ini` is mounted read-only into WordPress.

### Everyday Docker commands

```bash
docker compose up -d
docker compose stop
docker compose start
docker compose restart wordpress
docker compose down
docker compose pull
docker compose up -d --force-recreate wordpress
docker compose exec wordpress bash
docker compose exec wordpress ls -la /var/www/html/wp-content/themes/antoniomartin
docker compose exec wordpress ls -la /var/www/html/wp-content/plugins/am-professional-profile
docker compose --profile tools run --rm wp-cli theme list
docker compose --profile tools run --rm wp-cli plugin list
docker compose --profile tools run --rm wp-cli theme activate antoniomartin
docker compose --profile tools run --rm wp-cli plugin activate am-professional-profile
```

Run WP-CLI after WordPress installation. `down` preserves named volumes; **do not use `docker compose down -v` unless you intend to erase local WordPress and database data**. Avoid sharing `docker compose config` output because it can expose interpolated passwords.

## WordPress configuration

1. Activate the theme in Appearance → Themes and the plugin in Plugins.
2. Create and publish empty pages Home, Blog, CV, About and Contact as needed. Use slugs `cv`, `about`, `contact` for their corresponding PHP templates; leave the default page template selected.
3. Settings → Reading: select a static homepage (Home) and set Blog as the posts page.
4. Settings → Permalinks: choose Post name (`/%postname%/`) for a fresh site. For an existing site, preserve its URL structure or plan redirects before changing it.
5. Appearance → Menus: create a menu and assign Primary navigation. Use actual pages for CV and Blog. For homepage sections use links such as `/#about`, `/#latest-articles`, `/#contact` on root installations (include the installation path on subdirectory sites).
6. Create tags/categories and assign them through Posts → All Posts → Bulk actions → Edit. Tags link to their archive pages; individual posts retain unique slugs.

## Personalise your website

| Location | What to change |
| --- | --- |
| Settings → General / Site Identity | Site name, tagline, logo, site icon |
| Appearance → Customize → Header Image | Hero image (suggested 1920 × 650) |
| Header Settings | Height (default 450px), overlay (25%), tagline opacity (65%), tag radius (6px), show all tags |
| Professional identity | LinkedIn, GitHub, public email; X URL if the X extension is installed |
| Contact Section | Title and description |
| CV Settings | DOCX download URL (requires DOCX patch) |
| `inc/resume.en.json` | Replace bundled CV with your own valid JSON |
| `front-page.php` | Replace hard-coded Core expertise cards, quote and ribbon image |
| `template-parts/` | Review biography, hero, contact and other personal wording |
| `style.css` | Colours, layout, responsive rules and print styles |
| `assets/images/` | Replace personal photographs and images with assets you may redistribute |

Review all hard-coded names, links, screenshots, theme metadata and text before publishing. The GitHub button uses the configured GitHub URL in the updated hero. Social links are rendered by `am_social_links()` and empty URLs are omitted. The X extension adds `am_x` to the identity settings, an SVG icon and a link entry to that function. Keep the existing theme folder name unless you also update Compose mounts, workflow paths and WordPress activation commands.

## CV synchronisation

Create your own profile repository using the [companion README](https://github.com/amartinescalera/MyProfessionalProfile). Replace the local fallback JSON even when using remote synchronisation: it is displayed if no valid remote profile has been cached.

In Settings → Professional Profile (`/wp-admin/options-general.php?page=ampp`), enter:

```text
https://raw.githubusercontent.com/YOUR-USER/YOUR-PROFILE-REPO/master/data/resume.en.json
```

Use your actual branch (`main` or `master`). The repository must be publicly readable for this unauthenticated implementation. Click **Save and synchronise** and verify **Last successful sync**.

The plugin validates the URL against a strict pattern, requests JSON using `wp_safe_remote_get` (15-second timeout, no redirects, 512 KiB response limit), checks HTTP 200 and validates the expected fields. Successful data is stored in `ampp_resume`, timestamp in `ampp_updated`, status in `ampp_status` and URL in `ampp_url`. Invalid downloads do not overwrite the last valid data. `am_profile()` loads bundled JSON and applies `am_professional_profile`; the plugin overrides the profile with cached valid data. The plugin schedules `ampp_hourly` on activation and clears it on deactivation. WP-Cron is traffic-dependent, not an exact hourly scheduler.

```bash
docker compose --profile tools run --rm wp-cli cron event list
docker compose --profile tools run --rm wp-cli cron event run ampp_hourly
docker compose --profile tools run --rm wp-cli option get ampp_status
```

The CV is rendered at `/cv/`. Print / Save as PDF invokes the browser print dialog; select Save as PDF. This is separate from the pre-generated GitHub PDF. For DOCX, set Customize → CV Settings → DOCX download URL to:

```text
https://github.com/YOUR-USER/YOUR-PROFILE-REPO/releases/download/cv-latest/resume.en.docx
```

The button appears when a valid HTTP(S) URL is configured; this does not verify that the remote file exists. Test the release link in a private browser window.

## Production deployment

For manual installation, upload only the theme directory into `wp-content/themes/` and plugin directory into `wp-content/plugins/`, then activate them. Alternatively, use the separate SFTP workflows supplied in `.github/workflows/`.

The workflows run on pushes to `master` affecting their respective paths, or manual dispatch. They lint PHP 8.3, install lftp, configure verified SSH known hosts and mirror files over password-authenticated SFTP. Change branch filters if using `main`.

Create a GitHub environment named `production`, restrict deployment branches and optionally require approval. Configure these Actions secrets (repository or environment scope):

| Secret | Purpose |
| --- | --- |
| `SFTP_HOST` | Hosting SSH hostname |
| `SFTP_PORT` | SSH port, typically 22 |
| `SFTP_USERNAME` | Restricted deployment account |
| `SFTP_PASSWORD` | Account password |
| `SFTP_KNOWN_HOSTS` | Verified full SSH host key lines |
| `SFTP_THEME_PATH` | Remote `wp-content/themes/antoniomartin` path |
| `SFTP_PLUGIN_PATH` | Remote `wp-content/plugins/am-professional-profile` path |

```bash
ssh-keyscan -p 22 YOUR-SFTP-HOST > known_hosts.example
ssh-keygen -lf known_hosts.example
```

Verify fingerprints independently with your hosting provider before storing the full lines as the secret. Never disable strict host key checking. Confirm remote paths with your SFTP account; chroot-relative paths may differ from filesystem paths.

```bash
git add themes/antoniomartin
git commit -m "Update WordPress theme"
git push origin master
```

For plugin changes stage `plugins/am-professional-profile` instead. The mirror does not delete obsolete remote files and is not atomic. Back up first and use staging for risky changes. A rollback can redeploy a known-good commit; remove obsolete files carefully after verification. SFTP does not migrate WordPress database settings, pages, menus, media or plugin activation. Configure those separately in production. Do not copy local `.htaccess` blindly to a hosting installation.

## Troubleshooting

### Plugin not visible / directory empty inside Docker

```bash
ls -la plugins/am-professional-profile
docker compose exec wordpress ls -la /var/www/html/wp-content/plugins/am-professional-profile
docker compose up -d --force-recreate wordpress
docker compose --profile tools run --rm wp-cli plugin list
```

Check that the host directory contains the PHP file, the Compose path is correct and Docker Desktop can access the project directory. Recreating WordPress resolved the observed stale/empty mount without deleting data.

### CV or Blog returns 404

Check published pages and slugs, Settings → Reading and Permalinks. The Blog page must exist and be assigned as the posts page. Save permalinks again. Inspect Apache and rewrite rules:

```bash
docker compose --profile tools run --rm wp-cli post list --post_type=page --fields=ID,post_title,post_name,post_status
docker compose --profile tools run --rm wp-cli option get permalink_structure
docker compose exec wordpress apache2ctl -M | grep rewrite
docker compose exec wordpress cat /var/www/html/.htaccess
```

In the observed local setup, rewrite_module was enabled but `.htaccess` contained empty WordPress markers. For an Apache installation at the domain root, restore the standard rules (back up existing rules first):

```apache
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
```

Save this as `config/.htaccess` for the supplied bind-mounted setup. Historically, before adding the mount, the file was restored inside the container with `docker compose exec -T wordpress sh -c 'cat > /var/www/html/.htaccess'` (pipe the rules into stdin), then:

```bash
docker compose exec wordpress chown www-data:www-data /var/www/html/.htaccess
docker compose exec wordpress chmod 644 /var/www/html/.htaccess
docker compose cp wordpress:/var/www/html/.htaccess ./config/.htaccess
```

The copy command is for the pre-mount setup; do not copy a mounted file onto itself. Both services now mount `./config/.htaccess:/var/www/html/.htaccess:rw`. Recreate containers after changing mounts. On subdirectory, multisite or Nginx hosting, use the appropriate server rules instead. Check Apache AllowOverride if rewriting still fails.

### Configure a valid GitHub raw URL / Last successful sync: Never

The plugin accepts `.../OWNER/REPO/master/data/resume.en.json`, but rejects `.../OWNER/REPO/refs/heads/master/data/resume.en.json`, even though GitHub may serve both. Remove `/refs/heads`, use the actual repository and branch and save again. Branch names containing slashes are not supported by this validator.

### Download failed; previous data retained

Check public access, exact case/path, HTTP 200, outbound HTTPS/DNS/TLS on hosting and response size. From a terminal:

```bash
curl -fL https://raw.githubusercontent.com/YOUR-USER/YOUR-PROFILE-REPO/master/data/resume.en.json
```

A successful local request does not prove the production server can reach GitHub. The plugin does not follow redirects. Check hosting logs and test from the server if available.

### Invalid profile; previous data retained

Validate JSON syntax and field types using the companion repository schema. Keep every expected section, even if it is an empty array. Do not replace arrays of strings with objects.

### Host key verification failed during SFTP deployment

Verify the hostname, port and full known_hosts secret. For a nonstandard port use the same port in ssh-keyscan and the workflow. Diagnose with `ssh-keygen -F '[YOUR-SFTP-HOST]:2222' -f known_hosts.example` (use plain hostname for port 22). Verify any changed fingerprint with the provider. Also check credentials and remote directory permissions. Do not bypass host verification.

### Tag archives display uppercase text or excessive letter spacing

WordPress adds `tag` to the body class. A global `.tag` selector can therefore affect the whole page. Scope the date style to `p.tag` or `.tile > .tag` rather than `body.tag`. To remove archive title prefixes, optionally add `add_filter('get_the_archive_title_prefix', '__return_empty_string');` to functions.php.

### Different content widths or CV button fonts

Use a common screen-only wrapper width such as `width: min(1120px, 92%); margin-inline: auto;` and remove conflicting narrower max-widths on `.wrap.content`, `.wrap.am-resume` and `.wrap.profile-copy`. Check nested wrappers and preserve print rules. For PDF/DOCX button consistency, apply the same font family, size, weight, padding and line-height to `.am-print .btn`. Clear caches after CSS changes.

### Submenus always visible / multiple active menu underlines

Verify `assets/js/navigation.js` exists, loads successfully and matches the theme CSS. Check desktop, mobile and keyboard navigation. WordPress may mark same-page anchor links as current simultaneously; scope underline overrides to navigation links and preserve visible keyboard focus. Remove duplicate CV menu entries in Appearance → Menus. A missing page cannot be fixed by CSS.

### DOCX button missing or download returns 404

Apply the DOCX theme patch, configure CV Settings and publish. Verify the exact GitHub repository name, `cv-latest` release and `resume.en.docx` asset. Check the companion workflow ran on the default branch and the repository is public.

## Backups and security

Before deployment, back up database and WordPress uploads. Example local database backup (credentials expanded inside the container):

```bash
mkdir -p backups
docker compose exec -T mariadb sh -c 'mariadb-dump -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' > backups/database.sql
docker compose exec -T wordpress tar -czf - -C /var/www/html wp-content/uploads > backups/uploads.tar.gz
```

Check backup exit status and test restores in a separate environment. Keep backups private. The development stack enables debug logging; disable public error output and development settings in production. Update WordPress, PHP and dependencies regularly.

Before making the repository public:

- Ensure `.env`, backups, database dumps, private keys, IDE files and logs are ignored and untracked. Commit a placeholder-only `.env.example` instead.
- Inspect Git history and rotate any credentials ever committed; `.gitignore` does not remove tracked history. Use a history-cleaning tool or a fresh sanitised repository where necessary.
- Review personal data in fallback JSON, screenshots, images, Git history and releases. Do not publish private contact details or third-party assets without permission.
- Use GitHub Actions secrets, least-privilege SFTP and verified host keys. Never publish production credentials.

## Contributing and licence

Issues and improvements are welcome. Test changes locally, run PHP lint and check homepage, CV, blog, archives, mobile navigation and printing before submitting a pull request.

```bash
docker compose exec wordpress sh -c 'find wp-content/themes/antoniomartin wp-content/plugins/am-professional-profile -name "*.php" -type f -exec php -l {} \;'
```

A public repository is not automatically open source. Add an explicit LICENSE before inviting reuse; choose a licence compatible with WordPress and any bundled third-party code or assets. Personal CV data and branding may need separate terms.
