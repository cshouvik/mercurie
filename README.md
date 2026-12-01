# Mercurie v5

Modular PHP architecture for `mercurielabs.pro` with clean URLs, shared templates, unified form/tracking scripts, dynamic sitemap, and GitHub-managed deployments.

## Folder Structure

```text
v5/
├── config/
│   ├── site.php          # Site settings, .env loader, asset cache-busting
│   └── partners.php      # Single-source partner & offer registry
├── includes/
│   ├── head.php          # Shared <head> + SEO/OG tags + CSS loader
│   ├── header.php        # Shared navbar
│   ├── footer.php        # Shared footer + MERCURIE_TRACKING_CONFIG + <noscript> pixel
│   └── partners_table.php
├── pages/                # Route views (no separate per-partner asset folders)
│   ├── home.php
│   ├── partners.php
│   ├── privacy-policy.php
│   ├── terms.php
│   ├── refnow.php
│   └── rockettoons.php
├── assets/
│   ├── css/
│   └── js/               # tracking.js, forms.js, home.js, refnow.js, rockettoons.js
├── admin/                # Auth, lead dashboard, referral links, submit API
├── index.php             # Front router
├── sitemap.php           # Dynamic XML sitemap (served at /sitemap.xml)
├── go.php                # Outbound affiliate redirector
├── .htaccess             # Clean routes + 301 redirects for legacy *.html URLs
└── .env.example
```

## How to Add or Update a Partner

1. Edit `config/partners.php` and add (or update) an entry with its `slug`, `name`, `tagline`, `category`, `view`, and `products`.
2. Create `pages/<slug>.php` using `includes/head.php` and `includes/footer.php`.
3. Commit and push to GitHub. The new partner automatically appears on:
   - `/<slug>/`
   - `/partners/`
   - `/sitemap.xml`
   - `/admin/` and `/admin/links.php`

## Server Setup (First Time)

1. Copy `.env.example` to `.env` on the server and set:
   - `ADMIN_PASSWORD_HASH` (generate via `php -r 'echo password_hash("your-password", PASSWORD_DEFAULT), "\n";'`)
   - `META_PIXEL_ID`, `META_CAPI_TOKEN`, `WEBHOOK_URL`
   - Optionally `ADMIN_STORAGE_DIR` outside the webroot
2. Ensure `admin/storage/` (or `ADMIN_STORAGE_DIR`) is writable by PHP.

## GitHub Workflow & Safe Deployments

`admin/storage/leads.json`, `admin/storage/links.json`, and `.env` are gitignored so live server data and secrets are never overwritten.

```bash
# Push changes from local v5/
git add .
git commit -m "Describe change"
git push -u origin main

# Deploy on server (via SSH + git pull, or rsync excluding runtime files)
git pull --ff-only origin main
```
