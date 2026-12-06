# AGENTS.md — instructions for AI coding agents

## Goal
A personal portfolio website of a KBTU student (Arsen Abilmazhin, Information
Systems). It presents education (KBTU, major, previous school),
completed subjects, interests, achievements, extracurricular activities, skills,
future plans, contacts and a short privacy statement. It is built for the course
assignment TSIS #01 (Software Engineering, vibe-coded personal website).

## Scope
- **In scope:** a personal static-content site in **three languages: kk, ru, en**;
  responsive (mobile < 640px, tablet 640–1023px, desktop ≥ 1024px); accessible
  (WCAG 2.2 AA); a contact form with server-side validation; subtle animations.
- **Hosting:** InfinityFree (free subdomain, HTTPS). Deployment = upload the
  contents of `site/` into `htdocs/` via File Manager or FTP.
- **Stack:** **PHP 8, no frameworks, no database**, plain CSS, vanilla JS.
  No npm packages, no CDNs, no external fonts or trackers.
- **Out of scope:** authentication / login, database, CMS, comments, analytics,
  any third-party embeds.

## Repository structure
```
tsis01-site/
├── AGENTS.md              # this file
├── README.md              # overview, run/deploy instructions, credits, licences
├── DESIGN.md              # design system (tokens, components, a11y, motion)
├── LICENSE                # MIT for code; personal text and photos excluded
├── .gitignore
├── docs/
│   ├── requirements.md    # FR / NFR / user stories / acceptance criteria / backlog
│   ├── prerelease-review.md # pre-release review findings and fixes
│   ├── i18n-review.md     # full kk/ru/en string table with review notes
│   ├── content.md         # owner-provided facts (single source of truth)
│   ├── privacy.md         # content inventory, assets, public/private/omitted, risks
│   ├── design.md          # sitemap, wireframes, architecture, design decisions
│   ├── tests.md           # test cases, traceability table, results, defects
│   ├── ai-log.md          # AI exchanges, evaluation
│   ├── review.md          # agentic code review: accepted / corrected / rejected
│   ├── deployment.md      # launch: URL, deployed commit, checks, screenshots, limitations
│   ├── reflection.md      # 400–600 word reflection
│   └── diagrams/          # Mermaid sources: sitemap.mmd, usecase.mmd, components.mmd
└── site/                  # deploy root → InfinityFree htdocs/
    ├── .htaccess          # HTTPS redirect, security headers, 404, charset
    ├── index.php          # Home
    ├── education.php      # KBTU, major, previous school
    ├── subjects.php       # completed subjects with descriptions
    ├── activities.php     # hobbies, achievements, extracurricular
    ├── projects.php       # projects and skills (safe links only)
    ├── plans.php          # study and career plans
    ├── contact.php        # contact links, contact form, privacy statement
    ├── 404.php
    ├── inc/               # bootstrap.php (config, headers), i18n.php, header.php, footer.php
    │                      #   (not web-accessible)
    ├── lang/              # kk.php, ru.php, en.php — ALL user-facing text
    └── assets/
        ├── css/           # fonts.css, style.css
        ├── js/            # main.js
        ├── fonts/         # Inter woff2 (OFL)
        └── img/           # optimised photos
```

## Commands
```bash
php -S localhost:8000 -t site          # run locally → http://localhost:8000
php -l site/index.php                  # syntax-check one file
php tests/check_i18n.php               # whitelist, escaping, en fallback
php tools/check_i18n.php [--markdown]  # missing/extra keys, strings same as English
python tools/build_report.py .          # assemble 01_Report.md from docs/ (REPORT_STUDENT_ID=... only for the PDF copy)
for f in $(find site -name '*.php'); do php -l "$f"; done   # check all PHP files
```
PHP 8.x must be installed locally (`winget install PHP.PHP.8.3` on Windows).

## Conventions
- **Semantic HTML:** `header`, `nav`, `main`, `section`, `article`, `footer`,
  one `h1` per page, logical heading order, `figure/figcaption`, labelled forms.
- **All text lives only in `site/lang/*.php`** (one array per language with the
  same keys). Templates never contain hard-coded user-facing strings — including
  page titles, meta descriptions, alt text, button labels and validation messages.
- **Every key must exist in all three languages.** Missing translations are a bug.
- **Escape all output** with `htmlspecialchars($s, ENT_QUOTES, 'UTF-8')` (helper
  `e()`); `t('key')` already returns escaped text — never wrap it in `e()` again.
  Never echo raw request data.
- Validate all input on the server; JS validation is only a UX enhancement.
- **No secrets in the repository** (passwords, FTP credentials, API keys).
- **No invented facts.** Only information the owner provided. Anything missing
  is marked `TODO:` and must be resolved before release.
- Follow `DESIGN.md` for colours, typography, spacing, focus states and motion.
- UTF-8 without BOM, LF line endings, 4-space indent in PHP, 2-space in CSS/JS.
- Commit messages: imperative, short, one logical change per commit
  (e.g. `Add Kazakh translations for education page`).

## Acceptance criteria
See [`docs/requirements.md`](docs/requirements.md) — functional (FR-xx) and
non-functional (NFR-xx) requirements, user stories (US-xx) and acceptance
criteria (AC-xx). A change is done only when the related AC pass and the test
results in [`docs/tests.md`](docs/tests.md) are updated.
