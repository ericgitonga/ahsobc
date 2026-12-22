# Changelog

All notable changes to this project are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project
adheres to [Semantic Versioning](https://semver.org) (pre-1.0: MINOR = new features/user-facing
behaviour, PATCH = fixes/docs/housekeeping — see `SKILL.md`).

## [0.6.2] - 2026-12-22

### Security & Kenya DPA 2019
- Added Section 29 Privacy Policy (`public/privacy.php`) covering controller AHSOBC, archival & Forms A/B/C data, minors protection (s.33), cross-border Angryhosting/GitHub Actions safeguards (s.48), 90-day submitter PII retention (s.39), 7/14-day rights & Form C takedown SLA (ss.26, 40), and ODPC registration note (s.18); linked across `public/index.php` and `gallery_app.php` (closes #31).
- Hardened PHP session cookie flags (`HttpOnly`, `SameSite=Strict`, `Secure` on HTTPS, `use_strict_mode`) via `ahsobc_start_secure_session()` in `public/includes/crowdsourcing_guard.php` (closes #32).
- Deduplicated `submitter_name`/`submitter_email` out of `payload_json` before DB insert and added `ahsobc_purge_expired_submitter_pii()` plus `omeka/scripts/purge_submitter_pii.php` (closes #33).
- Enforced minor-cohort parental consent gate (`cohort >= current_year - 3`), immediate `quarantined_dpa` status + DPO alert logging on Form C `dpa_takedown`, and omitted `school_number` from unauthenticated `GET /api/gallery.php` `alumni_profiles` responses (closes #34).

## [0.6.1] - 2026-12-22

### Security
- Replaced unpinned `SamKirkland/FTP-Deploy-Action@v4.3.5` with verified Python `ftplib.FTP_TLS` and bundled `.github/certs/letsencrypt_geny_intermediates.pem`, SHA-pinned actions, and `permissions: contents: read` in `.github/workflows/deploy-ftp.yml` (closes #25).
- Changed `ahsobc_verify_editor_token()` in `public/includes/crowdsourcing_guard.php` to fail closed when `AHSOBC_EDITOR_TOKEN` is unset, restricting bypass strictly to loopback local E2E runs via `AHSOBC_ALLOW_LOCAL_EDITOR_BYPASS=1` in `.github/workflows/e2e.yml` (closes #27).
- Added `.github/dependabot.yml` for weekly GitHub Actions CVE monitoring (closes #26).
- Added regression tests in `tests/test_crowdsourcing_guard.php` and `tests/test_placeholder.php`.

## [0.6.0] - 2026-10-23

### Removed

- Removed the 5 placeholder SVG images (`public/assets/img/archive/*.svg`) and their seed catalog entries (`1932-athletics-squad`, `1958-chapel-choir-prefects`, `1985-25th-reunion-dinner`, `2018-casual-london-meetup`, `2026-centennial-founders-day`) so the Centennial Photo Gallery contains exclusively the **126 Class of 1975** photographs (`class-of-1975-001` through `class-of-1975-126`) (closes #23)

tag: `v0.6.0`

## [0.5.0] - 2026-10-23

### Added

- Ingested the **Class of 1975** Golden Jubilee & Reunion photograph collection (126 photographs in `public/assets/img/archive/class-of-1975/class-of-1975-001.jpg` … `126.jpg`) into the Omeka S catalog (`omeka/scripts/provision_schema.php`) and added a **Class Cohort Albums** shelf to the Flickr `Albums` tab (`public/includes/headless_gallery.php`) featuring the **Class of 1975** album (`/gallery/?cohort=1975`) with full per-image Lightbox metadata viewing and inline editing (closes #21)

tag: `v0.5.0`

## [0.4.0] - 2026-10-22

### Added

- Main page top navigation bar (`/`, `public/index.php`, `public/assets/css/main.css`) with brand header and direct navigation links to `Home` (`/`) and `Centennial Photo Gallery` (`/gallery/`), verified in `e2e/test_smoke.py` (closes #19)
- Kenya Data Protection Act (2019) Takedown / Privacy Objection workflow (`dpa_takedown` contribution type in `public/includes/crowdsourcing_guard.php` and a dedicated **DPA Takedown / Privacy Request** tab in the Gallery modal) (closes #17)

### Security

- Enforced cryptographic CSRF token verification (`ahsobc_csrf_token()`, `ahsobc_verify_csrf_token()`), optional `AHSOBC_EDITOR_TOKEN` constant-time verification (`ahsobc_verify_editor_token()`), and atomic `flock()` sliding-window rate limiting on `POST /api/gallery.php` and `POST /gallery/` metadata mutation routes (closes #16)
- Isolated unmoderated `face_id` submissions from public `archive_items.face_tags_json` until archivist moderation and filtered any `[Pending Moderation]` tags out of public `ahsobc_query_headless_gallery()` responses (closes #17)
- Blocked leading `-` and `|` spreadsheet formula injection payloads in `ahsobc_has_csv_injection()`, enforced formula injection checks on crowdsourced and edited text fields, removed the unpinned `git clone` fallback in `omeka/scripts/install_omeka.sh`, and added `Content-Security-Policy`, `Strict-Transport-Security`, `LIKE` wildcard escaping, and `JSON_HEX_TAG` encoding (closes #18)

tag: `v0.4.0`

## [0.3.0] - 2026-10-22

### Added

- Flickr-style Headless Omeka S Visual Gallery, Albums & Inline Metadata Editor (`/gallery/`, `/api/gallery.php`):
  - Clean Flickr-style sub-navigation (`Photostream`, `Albums`, `People`) and tight edge-to-edge Photostream image grid with period-styled archival previews (`public/assets/img/archive/*.svg`) and zero page clutter (closes #14)
  - Visual Album cover cards (`ahsobc_build_albums()`) organized by Occasion (`School Days`, `Milestone Reunion`, `Regional Gathering`, `Informal Encounter`), the 8 AHS Houses in institutional order (`Livingstone` → `Sellwood`), and Centennial Decades
  - Per-image Theatre Lightbox (`#ahsobc-lightbox` + `public/assets/js/gallery-ui.js`) with `←`/`→`/`Esc` navigation, Deep-Zoom, IIIF `xywh` face-tag bounding boxes, and an inline `✎ Edit Metadata` mode (`POST /api/gallery.php`, `ahsobc_update_item_metadata()`) to edit and save Title, Caption, Album/Category, House, Date, Cohort(s), and Location directly on any photograph
  - Clean `+ Submit Photo` modal dialog (`#upload-modal`) for uploading new photos or tagging classmates without cluttering the main Photostream

tag: `v0.3.0`

## [0.2.0] - 2026-10-22

### Added

- Phase 1 Omeka S v4.1.1 Centennial Photo Gallery (`/gallery/`) & main site integration:
  - Root Apache `.htaccess` security headers & `/api/health.php` readiness check (closes #4)
  - Omeka S v4.1.1 installer (`omeka/scripts/install_omeka.sh`), `RewriteBase /gallery/` config, non-executable `files/.htaccess`, and zero-Docker `./local-preview/setup.sh` runner on port `8890` (closes #5)
  - Pinned archival module manifest (`omeka/modules.lock.json`) and strict dependency activation order (`Common` → `CustomVocab` → `IiifServer` → `ImageServer` → `Mirador` → `CSVImport` → `Mapping` → `Collecting`) (closes #6)
  - Idempotent schema provisioner (`omeka/scripts/provision_schema.php`), `Alumni Photograph` & `Alumni Profile` Resource Templates, AHS Houses & Photo Context controlled vocabularies, and unit-tested `temporal_parser.php` + `cohort_helper.php` (closes #7)
  - Custom `ahsobc-centennial` Omeka S theme (`#0b8ed5` AHS shield blue), 1926–2026 Decade Timeline Scrubber, Mirador IIIF v3 Deep-Zoom Inspector, and 40-year Alumni Profile Lifespan comparison view (closes #8)
  - Pre-ingest CSV manifest validator (`public/includes/manifest_validator.php`, `omeka/scripts/validate_staging.php`) with formula-injection/path-traversal guards and canonical Centennial seed corpus (`omeka/staging/sample_manifest.csv`) (closes #9)
  - Moderated Crowdsourced Collecting workflows across all 4 Contribution Types, Mirador row/seat & IIIF `xywh` face identification, honeypot + sliding-window IP rate limiter, and Kenya DPA 2019 consent guardrails (`public/includes/crowdsourcing_guard.php`) (closes #10)
  - Hardened daily MySQL + media backup script (`scripts/backup_alumni_archive.sh` using `chmod 0600 ~/.my.cnf.ahsobc` and 14-day retention) and Angryhosting FTPS deployment workflow (`.github/workflows/deploy-ftp.yml`) (closes #11, closes #3)

tag: `v0.2.0`

## [0.1.0] - 2026-10-22

### Added

- Initial project scaffold: repo, branch protection, CI (`unit` and `e2e` gates on every PR),
  versioning, main PHP placeholder landing page, and issue-first workflow (closes #1)

tag: `v0.1.0`
