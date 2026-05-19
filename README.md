# Trend_Aura - E-Commerce Application

PHP + MySQL e-commerce platform.

## Local Setup

1. Import `database.sql` into phpMyAdmin
2. Place files in XAMPP `htdocs` folder
3. Access at `http://localhost/e-com-ai`

## Deploy to Production

### Step 1: Push to GitHub

```bash
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git branch -M main
git push -u origin main
```

### Step 2: Choose a Host

**Recommended:** Any shared hosting with PHP + MySQL (Hostinger, DreamHost, SiteGround).

### Step 3: Set up Database

- Create a MySQL database on your host
- Import `database.sql` via phpMyAdmin

### Step 4: Configure via Environment Variables

Set these in your hosting control panel:
| Variable     | Description              |
|-------------|--------------------------|
| DB_HOST     | MySQL host               |
| DB_NAME     | Database name            |
| DB_USER     | Database user            |
| DB_PASS     | Database password        |
| SITE_URL    | Your domain (e.g. https://example.com) |
| SITE_NAME   | Your site name           |
| SITE_EMAIL  | Contact email            |
| APP_ENV     | Set to `production`      |

### Step 5: Auto-Deploy via GitHub Actions

Add these **GitHub Secrets** (Settings → Secrets → Actions):
| Secret           | Description                       |
|------------------|-----------------------------------|
| FTP_HOST         | Your host's FTP server            |
| FTP_USER         | FTP username                      |
| FTP_PASSWORD     | FTP password                      |
| FTP_TARGET_DIR   | Path to public_html (e.g. `/public_html`) |

Push to `main` → auto-deploys via FTP.
