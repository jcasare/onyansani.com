# Onyansani

Website and content dashboard for **Onyansani Enterprise**, a Ghanaian fashion house making bespoke, corporate, traditional and casual wear. *Crafted in Ghana. Designed for the World.*

The public site showcases collections and takes enquiries by WhatsApp or the contact form. There's no online checkout yet. Everything on it is managed from the dashboard at `/admin`.

## Stack

| | |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Database | MySQL 8+ |
| Dashboard | Filament 5 |
| Front end | Blade, Tailwind CSS 4, Vite, a little plain JavaScript |
| Fonts and icons | Cormorant Garamond and Inter (self-hosted), Material Symbols as inline SVG |

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (`onyansani` by default) and fill in `DB_*` in `.env`. Set `SUPER_ADMIN_NAME` and `SUPER_ADMIN_EMAIL` for the first dashboard account. Then:

```bash
php artisan migrate --seed          # tables, starter content and the super admin
php artisan storage:link            # serves uploaded images
npm install && npm run build
```

The seeder prints a **temporary password** for the super admin once. Sign in at `/admin`, change it under your profile, and set up two-factor when asked.

Optional sample products and draft FAQs built from the brand photos:

```bash
php artisan db:seed --class=DemoContentSeeder
```

### Running locally

```bash
composer run dev     # web server, queue, logs and Vite together
```

Or run `php artisan serve` and `npm run dev` separately.

## Environment settings

Beyond the standard Laravel settings:

| Key | Purpose |
|---|---|
| `SUPER_ADMIN_NAME`, `SUPER_ADMIN_EMAIL` | First dashboard account, created by `db:seed` |
| `JOURNAL_ENABLED` | `false` hides the Journal from the public site; posts can still be prepared in the dashboard |
| `SESSION_ENCRYPT` | Keep `true` |
| `SESSION_SECURE_COOKIE` | `true` in production (HTTPS only) |
| `MAIL_*` | Needed for password reset and invite emails. With `MAIL_MAILER=log` they're written to `storage/logs/laravel.log` |

## Dashboard

| Section | What it manages |
|---|---|
| **Catalogue** | Collections (categories) and products, with gallery and variations |
| **Content** | Homepage (hero carousel and every section), About page, Journal, testimonials, FAQs |
| **Inbox** | Contact form enquiries and newsletter subscribers |
| **Settings** | Site settings (contact details, socials, logos) and users |

### Roles

| | Super Admin | Admin | Editor |
|---|---|---|---|
| Catalogue and content | ✓ | ✓ | Create and edit, no deleting |
| Inbox (customers' personal details) | ✓ | ✓ | – |
| Users and site settings | ✓ | – | – |

Super admins add users under **Settings → Users**. If you leave the password blank, the new user is emailed a link to choose their own. From the user list you can also send a password reset link or reset someone's two-factor. Everyone can change their own password from their profile, and the login page has **Forgot password?**.

### Images

- Uploads are cropped to the shape each section uses (4:5 products and collections, 16:9 hero, 3:2 journal) and resized, so they always fit.
- The site makes WebP copies at 480, 960, 1600 and 2400px on first use (in `storage/app/public/_v`) and serves the right size per screen.
- Each hero slide has a **Keep in view** setting. **Left third** and **Far left** move the photo right on desktop when the person stands on the left of the frame.

## Security

- Two-factor sign-in (authenticator app) is required for every dashboard user. Secrets are stored encrypted.
- Passwords must be at least 12 characters with mixed character types. In production they're also checked against known data breaches.
- Public forms have CSRF protection, a hidden spam trap and a minimum fill time, and are rate-limited to 3 per minute and 20 per day per visitor.
- Every page sends security headers: a strict Content Security Policy on the public site, frame and content-type protection, and HSTS over HTTPS.
- Rich text from the dashboard is sanitised before it's shown. Uploads are limited to JPEG, PNG and WebP up to 5MB.
- Deactivated users can't sign in.

## SEO

- Page titles, descriptions, canonical links, and Open Graph and Twitter/X sharing tags.
- Structured data (JSON-LD): the business as a clothing store, products (with price when shown), articles and breadcrumbs.
- `/sitemap.xml` lists published pages and refreshes when content changes.
- `/robots.txt` blocks `/admin` in production and blocks everything elsewhere, so staging copies stay out of search results.

## Tests

```bash
composer test
```

Covers public pages, hidden and unpublished content, form spam and rate limits, rich-text cleaning, security headers, roles and permissions, two-factor, invites and password resets, the sitemap and structured data.

## Deploying

1. `composer install --no-dev --optimize-autoloader` (this also republishes Filament's assets)
2. `npm ci && npm run build`
3. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`, `SESSION_SECURE_COOKIE=true`, and real `MAIL_*` and `DB_*` settings
4. `php artisan migrate --force`, then `php artisan storage:link`
5. `php artisan optimize`

Uploaded files live in `storage/app/public` and aren't in the repository. Back them up, or seed them again, separately.

After launch, submit `https://<domain>/sitemap.xml` in Google Search Console.

## Credits

Built by [iScript Systems](https://iscriptsystems.com). Icons are [Material Symbols](https://github.com/google/material-design-icons) (Apache 2.0, see `resources/icons/LICENSE`).
