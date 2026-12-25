# Martial Arts Club Manager — Generic Starter Template (MIT)

A discipline-agnostic, zero-dependency PHP 8.1+ & SQLite club portal template. Built for **any martial art** (Kung Fu, Muay Thai, Hapkido, Krav Maga, Boxing, Silat, etc.) with placeholder ranks, techniques, and terminology ready to customise.

Part of the **DoGymPortal** ecosystem, released under the **MIT License**.

## Customising for Your Martial Art
1. **Branding & Club Name:** Sign in as Admin and visit `/portal/admin/settings` to set your club name, wordmark, accent colour, seals, and landing copy.
2. **Ranks, Techniques & Terminology:** Edit `portal/app/syllabus.php` (`judo_mottos()`, `grades()`, `all_belt_ranks()`, `judo_terminology()`, `documents()`).
3. **PDF Documents:** Replace the sample PDFs in `portal/docs/`.

## Quick Start (Local)
```bash
./run-local.sh
```
Then visit `http://localhost:8080/portal/setup` to create the Head Instructor account.

## Exporting & Importing Data (Governing Body / Federation Sync)

All club records are stored in a standard SQLite database (`portal/data/club.sqlite`). You can export or import CSVs directly using the `sqlite3` CLI (or download a full database snapshot from **Admin → Club Settings & Updates**):

```bash
# 1. Always back up first
sqlite3 portal/data/club.sqlite ".backup 'backups/pre-sync.sqlite'"

# 2. Export members, rank certifications, or bout/training logs to CSV
sqlite3 -header -csv portal/data/club.sqlite "SELECT id, name, email, belt_rank, created_at FROM users;" > members.csv
sqlite3 -header -csv portal/data/club.sqlite "SELECT * FROM grade_certifications;" > gradings.csv
sqlite3 -header -csv portal/data/club.sqlite "SELECT * FROM training_logs;" > training_logs.csv

# 3. Import an external association CSV into a staging table for reconciliation
sqlite3 portal/data/club.sqlite ".mode csv" ".import federation_roster.csv staging_federation"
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
