# Judo Club Manager — Self-Hosting & Setup Guide (vWL1.0)

A self-contained, zero-dependency web application for managing a Judo club's grading syllabus, student progress, class attendance (including tablet kiosk mode), fight records, training logs, certificates, and optional club store.

Everything runs on plain PHP + SQLite—no Composer, no Node.js, no separate database server, and no build step required. It works out of the box on standard low-cost shared hosting (cPanel, LiteSpeed, Apache) as well as VPS servers.

---

## 1. System Requirements

### Minimum Server Requirements
- **PHP**: **8.1 or higher** (PHP 8.2 / 8.3 recommended)
- **Required PHP Extensions** (enabled by default on almost all PHP hosts):
  - `pdo_sqlite` / `sqlite3` (database)
  - `fileinfo` (validating uploaded profile photos, Hanko seals, and club images)
  - `json`, `session`, `mbstring`
- **Optional PHP Extensions**:
  - `zip` (`ZipArchive`) — enables one-click `.zip` software updates from the Admin UI (`/portal/admin/settings`)
  - `curl` — only needed if integrating with Dolibarr for store invoicing
- **Web Server**:
  - **Apache or LiteSpeed** with `mod_rewrite` enabled (`.htaccess` rules are already included in `portal/.htaccess` and `portal/data/.htaccess`)
  - **Nginx** or **Caddy** (see Nginx configuration snippet below)
- **Database**: **None to install** — SQLite (`portal/data/judo.sqlite`) is created and migrated automatically on first visit.
- **Disk Space**: ~20 MB for the application, plus space for any uploaded PDFs, photos, or optional local MP4 training videos.
- **HTTPS / SSL**: Strongly recommended in production (e.g., free Let's Encrypt SSL via cPanel/hosting panel) so login sessions and cookies are encrypted.

---

## 2. Installation (Shared Hosting / cPanel / FTP)

1. **Upload the files**
   Upload the entire contents of this folder to your webroot (for example `public_html/` or a subfolder like `public_html/judo/`).
   - The root `index.php` serves the public landing page.
   - The `portal/` folder contains the gated application.

2. **Set folder permissions**
   Ensure PHP can write to the database, upload, and backup directories:
   ```bash
   chmod 775 portal/data portal/assets/img/uploads backups
   ```
   *(On most cPanel/LiteSpeed hosts, `755` is sufficient if PHP runs as your account user; use `775` if the web server runs under a shared group.)*

3. **Optional: Configure `.env`**
   Copy `portal/.env.example` to `portal/.env` if you want to set timezone (`APP_TZ`), preset the initial admin account, or configure Dolibarr integration:
   ```bash
   cp portal/.env.example portal/.env
   ```
   > **Note:** Most club branding (club name, kanji, seals, colours, landing page text) can be configured directly in the web UI after setup—you don't need to edit `.env` for branding.

4. **Run First-Time Setup**
   Open your site in a browser and visit `/portal/setup` (e.g. `https://yourclub.org/portal/setup`).
   - Because no accounts exist yet, you will be prompted to create the **Head Sensei / Administrator** account.
   - The SQLite database (`portal/data/judo.sqlite`) is created automatically.

5. **Customise Your Club (`/portal/admin/settings`)**
   Once signed in as Administrator:
   - Go to **Sensei Portal → ⚙️ Club Settings & Updates** (`/portal/admin/settings`).
   - Set your **Club Name**, **Japanese Kanji mark**, **Wordmark**, **Default Dojo Location**, **Certificate ID Prefix**, and **Accent Colour**.
   - Upload your **Dojo Kaku-in Seal**, **Default Sensei Seal**, **Club Emblem/Favicon**, and **Landing Page Hero Image** (or keep the included generic placeholders).
   - Customise the landing page headline, introduction, examination card text, and footer attribution.

6. **Invite Instructors & Students**
   - From **Sensei Portal** (`/portal/admin`), click **+ Invite New Student** to generate 14-day invitation links for members, coaches, and other Senseis.

---

## 3. Nginx Configuration (If Not Using Apache/LiteSpeed)

If you host on Nginx instead of Apache/LiteSpeed, `.htaccess` files are ignored. Add the following to your Nginx `server` block (adjust `/portal` if installed in a subfolder):

```nginx
# Block direct access to SQLite database, app internals, and .env
location ~* ^/portal/(app|data|\.env) {
    deny all;
    return 403;
}

# Route all portal requests to the front controller
location /portal/ {
    try_files $uri $uri/ /portal/index.php?$query_string;
}
```

---

## 4. Backups & Updating Your Instance

Your club's database (`portal/data/judo.sqlite`), `portal/.env`, uploaded seals/photos (`portal/assets/img/uploads/`), and videos (`portal/videos/`) are preserved across updates.

### Creating Backups
- **From the browser**: Go to **Sensei Portal → ⚙️ Club Settings & Updates** and click **⬇ Download SQLite Backup** to download a consistent snapshot of `judo.sqlite`.
- **On the server**: Copy `portal/data/judo.sqlite` (or use `sqlite3 portal/data/judo.sqlite ".backup 'backups/backup.sqlite'"`).

### Applying Software Updates
- **Option A — In-App ZIP Update**:
  In **Sensei Portal → ⚙️ Club Settings & Updates**, upload a new whitelabel release `.zip` archive. The portal automatically backs up your SQLite database into `backups/`, extracts the updated application files, skips your `portal/data/`, `.env`, and uploads, and runs any new database migrations automatically.
- **Option B — CLI / Git (`./update.sh`)**:
  If you cloned via Git or have SSH access, run:
  ```bash
  ./update.sh
  ```
  Or pass a release zip file:
  ```bash
  ./update.sh /path/to/judo-whitelabel-WL1.1.zip
  ```
  `update.sh` backs up the database to `backups/`, updates the code, and runs `php -l` syntax checks across all PHP files.

---

## 5. Local Testing (Mac / Linux / Windows with PHP)

To preview locally without installing Apache or Nginx:

```bash
./run-local.sh
```
Or manually:
```bash
php -S localhost:8080
```
Then open `http://localhost:8080` in your browser.


---

## Security & Deployment Checklist

1. **Change the Default Kiosk PIN Immediately:**
   If you did not set a custom PIN during `/setup` (or are upgrading an existing database), go to **Sensei Portal → Global Dojo Kiosk PIN** and change it from the legacy default (`1882`) immediately.
2. **Protect `portal/app/`, `portal/data/`, and `portal/.env`:**
   - **Apache:** Ensure `AllowOverride All` is enabled so `portal/.htaccess` and `portal/assets/img/uploads/.htaccess` are enforced.
   - **Nginx:** Add the following to your server block:
     ```nginx
     location ~ ^/portal/(app|data|\.env) {
         deny all;
         return 403;
     }
     location /portal/ {
         try_files $uri $uri/ /portal/index.php?$query_string;
     }
     ```
   - **Caddy:**
     ```caddyfile
     @blocked path /portal/app/* /portal/data/* /portal/.env*
     respond @blocked 403
     ```
3. **Private Uploads:** Credential PDFs/images, signatures, and personal hanko seals are stored in `portal/data/uploads/` and served only to authenticated users via `/uploads/{filename}`.
4. **Building a Clean Release Zip:** Run `./build-release.sh` to generate a distribution archive in `dist/` with `.env`, `portal/data/`, `backups/`, and user uploads automatically excluded.


---

## Financial Transactions & Dolibarr Integration

For store orders, event payments, and recurring memberships, the portal integrates with **Dolibarr ERP/CRM (v18–v20+)** via REST API:

1. **Required Dolibarr Modules:** Enable **Invoices (`modFacture`)**, **REST API (`modApi`)**, and **Stripe (`modStripe`)** in your Dolibarr instance.
2. **Recurring Memberships Plugin:** Install the bundled Dolibarr module `integrations/dolibarr/dolirecurring-1.0.6.zip` (*DoliRecurringAPI v1.0.6*, GPLv3+) in your Dolibarr `custom/` directory (via **Home → Setup → Modules/Applications → Deploy external module**) to enable recurring invoice templates (`FactureRec`) over the API.
3. **Configure in Portal:** Enter your Dolibarr Test/Production URL and API key in **Dojo Store → Dolibarr Settings** (or via `DOLIBARR_*` variables in `portal/.env`).


---

## License & Support

- **Portal Software:** Released under the **MIT License** (see [LICENSE](LICENSE)). Clubs are free to self-host, customize, and extend the portal.
- **Dolibarr Plugin (`integrations/dolibarr/dolirecurring-1.0.6.zip`):** Released separately under **GPLv3+** as required by the Dolibarr module ecosystem.
- **Commercial Support & Hosting:** Managed hosting, onboarding, and custom development services are available upon request.


---

## Judo Australia Ecosystem Alignment

For Australian clubs, the portal is designed to complement—without replacing—official **Judo Australia (JA)** and state association platforms:
- **Membership & Insurance:** Official national registrations and grading submissions continue through **revolutioniseSPORT (RevSport)**; clubs can track member records, grading readiness, and JA/IJF credential flags in the portal.
- **Tournaments:** Competition bouts and shiai points from **Smoothcomp** and **JudoManager** events can be logged in the portal's Fight Record.
- **Coaching & Integrity (CAF 2.0):** Coaches can record **Australian Sport Learning Centre**, **Sport Integrity Australia (SIA Edge)**, and **WWCC** certificates with awarded dates, renewal dates, `JA/IJF Required` flags, and PDF/image attachments.

---

## 6. Exporting & Importing Data (Governing Body / Federation Sync)

All dojo records are stored in a standard SQLite database (`portal/data/judo.sqlite`). You can export or import CSVs directly using the `sqlite3` CLI (or download a full database snapshot from **Sensei Portal → ⚙️ Club Settings & Updates**):

```bash
# 1. Always back up first
sqlite3 portal/data/judo.sqlite ".backup 'backups/pre-sync.sqlite'"

# 2. Export members, grading certifications, or fight records to CSV
sqlite3 -header -csv portal/data/judo.sqlite "SELECT id, name, email, belt_rank, created_at FROM users;" > members.csv
sqlite3 -header -csv portal/data/judo.sqlite "SELECT * FROM grade_certifications;" > gradings.csv
sqlite3 -header -csv portal/data/judo.sqlite "SELECT * FROM fight_records;" > fights.csv

# 3. Import a governing-body CSV (e.g. RevSport / Smoothcomp) into a staging table
sqlite3 portal/data/judo.sqlite ".mode csv" ".import federation_roster.csv staging_federation"
```

## Optional Local Sample Data (Testing & Review)

To populate your local gitignored SQLite database with sample Admin/Instructor and Member accounts, grading progress, training logs, bout records, and journal entries:

```bash
php seed-dev.php
./run-local.sh
```

> `seed-dev.php` is CLI-only (it returns `403 Forbidden` over HTTP) and writes only to the gitignored `portal/data/*.sqlite` file.

## Linking Technique Videos in the Portal

1. **Local MP4 / WebM Videos (Self-Hosted):** Drop `.mp4` or `.webm` files into `portal/videos/` (gitignored). They are automatically listed and streamed in **Video Vault** (`/portal/videos`) with HTTP byte-range seek support.
2. **YouTube Technique Demonstrations:** Add or embed your club's or governing body's YouTube links in `portal/app/views/video.php` (Video Vault) or `portal/app/views/grade.php` (per-grade sidebar links).
