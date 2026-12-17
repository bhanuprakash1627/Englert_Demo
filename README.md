# Englert Demo (Drupal 11)

A Drupal 11 demo website built for **Englert Inc.** (commercial and residential metal roofing, wall panels, and gutter systems), configured for local development with **DDEV** and automated 24/7 hosting deployment via **GitHub Actions**.

- **Live Demo:** [https://freedev.app](https://freedev.app)
- **Local URL:** `https://ddev.site`

---

## Tech Stack

- **CMS:** Drupal 11
- **PHP:** 8.4
- **Database:** MariaDB 11.8 / MySQL
- **Custom Theme:** `englert_theme` (`web/themes/custom/englert_theme`)
- **Local Environment:** DDEV (Docker)
- **CI/CD:** GitHub Actions (`SamKirkland/FTP-Deploy-Action`)

---

## Project Structure

```text
englert-demo/
├── .github/workflows/deploy.yml   # Automated FTP deployment on push to main
├── web/                           # Drupal document root
│   ├── core/                      # Drupal 11 core
│   ├── modules/contrib/           # Contributed modules (e.g., Webform)
│   ├── themes/custom/englert_theme/ # Custom Englert theme, CSS, JS, and images
│   ├── sites/default/settings.php # Environment-aware DB & proxy configuration
│   └── index.php                  # Front controller with SSL/proxy normalization
├── vendor/                        # Composer PHP dependencies
├── .htaccess                      # Root rewrite routing traffic into /web
├── composer.json                  # PHP dependency manifest
└── composer.lock                  # Locked dependency versions
```

---

## Local Development Setup (DDEV)

### Prerequisites
- [Docker Desktop](https://docker.com)
- [DDEV](https://readthedocs.io)

### Steps
1. **Clone the repository:**
   ```bash
   git clone https://github.com/bhanuprakash1627/Englert_Demo.git
   cd englert-demo
   ```
2. **Start DDEV:**
   ```bash
   ddev start
   ```
3. **Import your local database backup (if available):**
   ```bash
   ddev import-db --file=database.sql
   ```
4. **Open the local site:**
   ```bash
   ddev launch
   ```

---

## Automated Live Deployment

Every push to the `main` branch triggers `.github/workflows/deploy.yml`, which automatically uploads modified files to the live InfinityFree server (`/htdocs/`) over FTP while preserving live uploaded media (`web/sites/default/files/`).

### Required GitHub Repository Secrets
To enable automated deployment, configure these secrets under **Settings → Secrets and variables → Actions**:

| Secret Name | Description |
| :--- | :--- |
| `FTP_SERVER` | Hosting FTP hostname (`ftpupload.net`) |
| `FTP_USERNAME` | Hosting account FTP username |
| `FTP_PASSWORD` | Hosting account FTP password |

### Deploying Changes
```bash
git add .
git commit -m "Describe your update"
git push origin main
```

---

## Environment Configuration Notes

- **Environment Detection:** `web/sites/default/settings.php` automatically switches between local DDEV credentials (`IS_DDEV_PROJECT=true`) and live database credentials.
- **Reverse Proxy & SSL:** `web/index.php` normalizes `HTTPS` and `/web/` rewrite paths before Symfony initializes so admin forms, cache clears, and asset URLs resolve cleanly behind SSL proxies.
