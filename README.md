<div align="center">

# 🦞 lobclawlabs.xyz

### Source code for the LOBCLAW LABS website

[![Website](https://img.shields.io/badge/website-lobclawlabs.xyz-FFE156?style=flat-square&labelColor=0A0E1A)](https://lobclawlabs.xyz)
[![License](https://img.shields.io/badge/license-MIT-FF4D6D?style=flat-square&labelColor=0A0E1A)](LICENSE)
[![Stack](https://img.shields.io/badge/stack-HTML%20·%20PHP%20·%20MySQL-00F0FF?style=flat-square&labelColor=0A0E1A)]()

</div>

---

## What's in here

The full source for [lobclawlabs.xyz](https://lobclawlabs.xyz) — landing page, whitepaper, docs, FAQ, build dashboard simulator, and PHP backend.

```
website/
├── index.html              # Landing page
├── build.html              # AI builder dashboard
├── whitepaper.html         # $CLOB whitepaper
├── docs.html               # Documentation
├── faq.html                # FAQ
├── governance.html         # Governance overview
├── privacy.html            # Privacy policy
├── terms.html              # Terms of service
├── lobclaw.js              # Frontend ↔ backend integration
│
├── api/                    # PHP API endpoints
│   ├── ca.php              # CA + launch state
│   ├── stats.php           # Dynamic counters
│   ├── waitlist.php        # Email/wallet signup
│   ├── health.php          # Health check
│   └── .htaccess           # Security headers
│
├── config/                 # Backend config (sensitive)
│   ├── db.php              # Database credentials
│   ├── helpers.php         # Shared utilities
│   └── .htaccess           # Block direct access
│
├── sql/
│   └── schema.sql          # MySQL schema
│
├── favicons/               # All favicon sizes
└── README.md               # You are here
```

## Stack

- **Frontend**: HTML5 + CSS3 + Vanilla JS (no framework, no build step)
- **Fonts**: Press Start 2P + JetBrains Mono (Google Fonts CDN)
- **Backend**: PHP 8.x + PDO + MySQL
- **Hosting**: Hostinger
- **Token**: Solana (SPL) via pump.fun

No bundler. No transpiler. Just files. Drop into `/public_html/` and ship.

## Quickstart (local development)

### 1. Clone

```bash
git clone https://github.com/lobclawlabs/website.git
cd website
```

### 2. Setup database

```bash
# Create MySQL database (or use SQLite for dev)
mysql -u root -p < sql/schema.sql
```

### 3. Configure

Copy `config/db.example.php` to `config/db.php` and fill in credentials:

```php
define('DB_NAME', 'your_db_name');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_password');
```

### 4. Serve locally

```bash
php -S localhost:8000
```

Open [http://localhost:8000](http://localhost:8000).

## Deploying to Hostinger

1. Upload all files to `/public_html/` via File Manager or FTP
2. Create MySQL database in hPanel
3. Run `sql/schema.sql` in phpMyAdmin
4. Update `config/db.php` with credentials
5. Test: `https://yourdomain.xyz/api/health.php`

Full setup guide in the [docs](https://lobclawlabs.xyz/docs.html).

## Architecture

```
┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│   Browser    │ ──HTTP→ │  Hostinger   │ ──PDO→  │    MySQL     │
│  (HTML/JS)   │         │   (PHP API)  │         │   Database   │
└──────────────┘         └──────────────┘         └──────────────┘
       ↓                        ↑
       │ lobclaw.js polls       │
       │ /api/ca.php every 30s  │
       └────────────────────────┘
```

**Launch-day magic**: update `settings.ca_address` in DB → all pages auto-sync within 30s. No HTML edits needed.

## API endpoints

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/api/health.php` | GET | Service health check |
| `/api/ca.php` | GET | Get CA + launch state |
| `/api/stats.php` | GET | Dynamic counters (AIs built, builders online, waitlist) |
| `/api/waitlist.php` | POST | Email + optional wallet signup |

All endpoints return JSON. CORS restricted to `lobclawlabs.xyz`.

## Security

- ✅ PDO prepared statements (SQL injection prevention)
- ✅ Honeypot field on waitlist form (anti-bot)
- ✅ Per-IP rate limiting (5 signup/hour, 60 fetch/hour)
- ✅ Solana wallet base58 validation
- ✅ HTTPS enforced (Hostinger Let's Encrypt)
- ✅ `.htaccess` blocks direct access to `config/`
- ✅ No credentials in code (env-loaded)

## Contributing

Currently in pre-launch mode — focus is shipping the launch on **May 5, 2026**.

Post-launch we welcome:
- 🐛 Bug reports via [Issues](https://github.com/lobclawlabs/website/issues)
- 💡 Feature suggestions
- 🌐 Translations (especially Bahasa Indonesia, Spanish, Mandarin)
- 🎨 Theme/style PRs

Open an issue first to discuss before submitting a PR.

## License

MIT — see [LICENSE](LICENSE).

You're free to fork, modify, and self-host. If you do something cool with it, [tag us on X](https://x.com/LobclawLabs) — we'd love to see.

---

<div align="center">

**Build any AI. Free, forever.** 🦞

[Website](https://lobclawlabs.xyz) · [Whitepaper](https://lobclawlabs.xyz/whitepaper.html) · [Twitter](https://x.com/LobclawLabs) · [Telegram](https://t.me/lobclawlabs)

</div>
