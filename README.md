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
