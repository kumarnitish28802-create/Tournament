# BOOYAH ESPORTS — Official Website

Official website of the **Booyah Esports** mobile esports tournament app — tournaments, downloads, support and a complete admin panel.

Built with **zero dependencies**: pure PHP 8 + vanilla CSS/JS. Upload the files to any PHP hosting and it runs — no npm, no build step, no database server.

---

## Highlights

- Premium esports design: dark theme, aurora glows, glass cards, animated icons, scroll reveals, phone mockups — fully responsive
- **Admin panel at `/raj/`** — controls the whole site with instant publishing
  - **Coming Soon mode** (custom message + live countdown + email capture) and **Maintenance mode** — one toggle each
  - Tournaments CRUD — real events only, nothing fake is ever displayed
  - APK upload or external download link + real download counter
  - Media uploads: logo, hero art, app screenshots, social share image
  - Contact form inbox (real submissions stored on the server)
  - Announcements/changelog that feed the homepage ticker & download page
  - Change admin username/password anytime
- Full SEO: unique meta per page, canonical, Open Graph, Twitter cards, JSON-LD (Organization, WebSite, SoftwareApplication, FAQPage, BreadcrumbList, ItemList), `robots.txt`, dynamic `sitemap.php`, branded 404
- AEO/GEO ready: question-form FAQ with matching schema, `llms.txt` guidance file for AI crawlers (ChatGPT, Perplexity, Claude), clean semantic HTML
- Security: hashed admin password (bcrypt), CSRF tokens on every form, brute-force lockout (5 tries → 10 min), hardened session cookies, runtime data denied to the public

---

## Quick Start (local)

```bash
php -S localhost:8080        # from this folder
# open http://localhost:8080
```

Requirements: PHP 8.0+ (works on 7.4+ too), nothing else.

## Deploy (2 minutes)

**Shared hosting (Hostinger, Namecheap, InfinityFree…):**
1. Upload every file from this folder into `public_html/` (via File Manager or FTP).
2. Make sure the `data/` folder is writable (755 is fine on most hosts).
3. Done — open your domain. Site is live, admin panel is at `yourdomain.com/raj/`.

**VPS / Node-less servers:** any Apache/Nginx + PHP-FPM stack works. Nginx users: the included `.htaccess` is Apache-only — add equivalent rules (pretty URLs are optional; all links use `.php` and work without rewriting).

**First things to do after deploy:**
1. Log in at `/raj/` with the default credentials and **change them** (Account page).
2. Admin → Site Content → set your real support email.
3. Admin → App & APK → upload your APK or set the external download link.

---

## Admin Panel — `/raj/`

Default credentials: username **`rajpapa`**, password **`28@AbhiBeta`** — change them immediately after first login (Account page). They are stored as bcrypt hashes; the plain text is never written anywhere.

| Page | What it controls |
|---|---|
| **Dashboard** | Live counts (tournaments, messages, real APK downloads), quick actions |
| **Site Modes** | **Coming Soon ON/OFF** (message + optional countdown + email capture) · **Maintenance ON/OFF** — saves are instantly global; admins always see the real site with a preview banner |
| **Site Content** | Brand name, hero headline/subtitle, accent word, about text, games list, support email, social links, SEO defaults |
| **Tournaments** | Add / edit / delete real tournaments — game, mode, map, entry type & fee, prize pool, per-kill reward, start time, slots & filled count, status, rules. Public page + homepage update instantly |
| **Announcements** | Homepage ticker items + app release notes (shown on the download page changelog) |
| **App & APK** | Download mode: none (shows honest "coming soon") / uploaded APK / external link · version, min Android, Play Store URL · real download counter with reset |
| **Media** | Replace logo, hero phone art, 3 app screenshots, social share (og) image — upload files or set URLs |
| **Messages** | Contact form inbox + "notify me" emails from the Coming Soon page — read/unread, reply, delete |
| **Account** | Change admin username & password (min 8 chars) |

### How "publishing" works here

This site is **self-hosted PHP** — every save writes to the `data/` folder on your server and goes **live immediately for all visitors**. No build, no deploy step. Backups = copy the `data/` folder.

---

## Images — where & how to replace

Bundled artwork is branded and production-ready, but everything is replaceable from **Admin → Media** (upload = instant apply) or by editing `assets/img/` files directly:

| File | Purpose | Recommended size |
|---|---|---|
| `assets/img/logo.svg` | Brand mark (header, footer, login, gates) | square 512×512 (SVG or PNG via admin) |
| `assets/img/favicon.svg` + `favicon.ico` | Browser tab icon | 64×64 |
| `assets/img/icon-192.png` / `icon-512.png` | PWA / Android icons | exact sizes |
| `assets/img/og-image.png` | Social link preview (WhatsApp / Telegram / X / Facebook) | 1200×630 PNG |
| `assets/img/app-hero.svg` | Art inside the hero phone | 720×1560 |
| `assets/img/shot-1.svg` … `shot-3.svg` | App screenshots showcase | 720×1560 each |

PNG icons & the og-image are bundled as base64 inside `includes/binary-assets-*.php` and are **auto-extracted to `assets/img/` on the first request** — so the repo stays 100% text and hosts anywhere. If the folder `assets/img/` is writable (755), this happens automatically; you can also run `php scripts/emit-assets.php` once manually.

> Tip: after uploading your own images via the admin Media page, they are stored under `data/uploads/` and served through `/media.php?file=…` — nothing to configure.

---

## Project structure

```
├── index.php            Home (hero, features, steps, tournaments, showcase, FAQ, CTA)
├── download.php         App download page (version, install steps, changelog)
├── tournaments.php      Tournament board (filters, detail modal, real data only)
├── contact.php          Support page (form → admin inbox)
├── privacy.php          Privacy Policy
├── terms.php            Terms of Use
├── 404.php              Branded 404
├── dl.php               Real APK delivery + download counter
├── media.php            Secure public server for uploaded images
├── robots.php           Dynamic robots.txt (correct on any domain)
├── sitemap.php          Dynamic XML sitemap
├── llms.txt             GEO guidance for AI crawlers (ChatGPT, Perplexity, Claude…)
├── manifest.webmanifest PWA manifest
├── .htaccess            Pretty URLs, 404, security headers, cache, data protection
├── raj/                 Admin panel (login + 9 management pages)
├── includes/            Framework: config, storage, settings, auth, SEO, theme, gate
├── assets/              css/ js/ img/  — design system & artwork
├── data/                Runtime storage (auto-created; gitignored)
└── scripts/emit-assets.php  Extract bundled PNGs manually if needed
```

---

## Data & backups

All admin content lives in `data/*.json.php` files (settings, tournaments, announcements, messages, uploads). They are:
- protected by a PHP exit-guard (direct requests return **403**, never the JSON)
- excluded from search engines via `robots.txt`
- excluded from git (see `.gitignore`)

**Backup = copy `data/`**. Migration = upload your `data/` folder to the new host.

---

## SEO checklist after going live

1. Admin → Site Content → set the final brand copy + support email
2. Update the two sitemap lines in Google Search Console & Bing Webmaster (submit `yourdomain.com/sitemap.php`)
3. Replace `assets/img/og-image.png` with your branded 1200×630 banner (or keep ours — it's ready)
4. Add your social links (they appear on the site **and** in the Organization schema)

---

## Troubleshooting

| Problem | Fix |
|---|---|
| Admin saves fail with "could not save" | Make `data/` writable: `chmod -R 755 data` (or 775 depending on host) |
| APK upload says "size limit" | Shared hosts cap uploads (2–64 MB). Use the **External link** mode instead |
| 404 on `/download` (without .php) | Pretty URLs need Apache + `.htaccess`. All internal links already use `.php`, so nothing breaks — or enable `AllowOverride All` |
| Locked out of admin | Wait 10 minutes (brute-force lock) or edit `includes/config.php` → set `BOOYAH_ADMIN_USER` / `BOOYAH_ADMIN_PASS` overrides, log in, then change credentials normally |
| Want to reset everything | Stop the site, delete `data/`, reload — the site regenerates defaults on first request |

---

*Booyah Esports — Play Hard. Win Fair. BOOYAH!*
