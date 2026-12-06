# Pre-release review (06.12.2026)

Reviewer: AI agent (Claude Code, Claude Opus 5.5) on request of the owner; every
finding re-checked by running the tools listed at the end.
Line numbers refer to the state **after** the fixes (commit after this review).

## 1. Unused code, CSS, JS, files, dependencies

| # | File : line | Finding | Action |
|---|---|---|---|
| 1.1 | `site/assets/css/style.css` (`:root`, former lines 15 and 32) | CSS variables `--surface-soft` and `--r-sm` defined but never used | **Removed** |
| 1.2 | `site/assets/css/style.css` | All class selectors checked against PHP/JS — every class is used | No change |
| 1.3 | `site/assets/js/main.js` | All functions (`initMenu`, `initReveal`, `initForm`, `focusFormResult`) are called; the `label` variable and `data-label-*` attributes were already removed in an earlier fix | No change |
| 1.4 | `site/inc/*.php`, pages | Every PHP function is called at least once | No change |
| 1.5 | `site/lang/*.php` | Every translation key is used by a template (static or dynamic prefix such as `nav.` / `pages.`) | No change |
| 1.6 | `tests/check_translations.php` | Duplicates `tools/check_i18n.php` (same key-parity check) | **File deleted**; references updated in `AGENTS.md:64`, `docs/design.md`, `docs/privacy.md:9` |
| 1.7 | Dependencies | The deployed site has **no** dependencies (no npm, Composer, CDN). Test-only tools (puppeteer-core, axe-core, mermaid) are not in the repo and not deployed | No change |

## 2. Placeholder text, lorem ipsum, TODO

| # | File : line | Finding | Action |
|---|---|---|---|
| 2.1 | whole repo | `lorem`, `ipsum`, `placeholder`, `FIXME`, `TBD`: **none** found. `name@example.com` in validation messages is an intentional example | No change |
| 2.2 | `site/` | No `TODO` in any page or translation (`tools/check_i18n.php` reports 0) | No change |
| 2.3 | `README.md:9` | `Public URL: TODO` | **Kept** — filled after deployment (T8) |
| 2.4 | `docs/privacy.md:10`, `:84` | Owner must confirm translation review date and 2FA | **Kept** — owner action |
| 2.5 | `docs/requirements.md` §10 | Empty checkpoint table | **Kept** — filled by owner after each checkpoint |

## 3. Claims not supported by `docs/content.md`

| # | File : line (en; same line in ru/kk) | Was | Now | Reason |
|---|---|---|---|---|
| 3.1 | `site/lang/*.php:111` | "…from basic syntax to writing working programs on my own" | "I learned to write code in Python and C++." | Owner only said "learned to write code in Python and C++" |
| 3.2 | `:112` | "design **relational** databases and write **queries**" | "build databases using SQL" | content.md: "how to build databases in SQL" |
| 3.3 | `:113` | "**break down** complex problems…" | "come up with solutions for complex problems" | Exact owner wording |
| 3.4 | `:114` | "…build programs out of classes and objects" | "studied object-oriented programming in Java" | content.md: "OOP — completed in Java" |
| 3.5 | `:115` | "…and how devices exchange data" | "how computer networks work" | Exact owner wording |
| 3.6 | `:129` | caption "on the **day of the award**" | "With friends — grant photo" | Date/occasion of the photo is not stated |
| 3.7 | `:131` | "not a member of student **clubs**… main activity is cooking" | "At the moment I do not take part in extracurricular activities." | content.md: "Extracurricular: none"; "main activity" is an interpretation |
| 3.8 | `:146` | "…**future projects will be** on GitHub" | "My code is on GitHub." | Promise not made by the owner |
| 3.9 | `:155` | "…courses are the **foundation** for backend development" | sentence removed | Opinion added by AI |
| 3.10 | `site/lang/*.php` home lead | "KBTU **in Almaty**" | kept; `docs/content.md` updated: "KBTU (Almaty)" | Fact about the university, not about the owner |

`docs/i18n-review.md` regenerated with the new texts.

## 4. Secrets and personal data

| # | Check | Result |
|---|---|---|
| 4.1 | `git grep -i "password|secret|api_key|token|ftp"` | Only documentation/`.gitignore` rules, the CSRF token logic and a test payload — **no secrets** |
| 4.2 | Phone numbers (`+7`, `8 (7…`), home address, grades/GPA, ID numbers | **None** in site or docs (only in "omitted" rows of `docs/privacy.md`) |
| 4.3 | Local paths / OS user name | None in repo files |
| 4.4 | Photo metadata | EXIF/GPS absent in all published images (checked with Pillow) |
| 4.5 | Patronymic | Only in `docs/content.md`, marked "not published" |
| 4.6 | E-mail `abilmazinarsen@gmail.com` | Published by owner's decision (`site/inc/bootstrap.php:18`); separate address recommended in `docs/privacy.md` §5 |

## 5. Repeated code extracted into functions

| # | File : line | Duplication | Action |
|---|---|---|---|
| 5.1 | `site/inc/header.php:97`, `site/contact.php:100`, `site/projects.php:15` | External link markup `<a … rel="noopener noreferrer" target="_blank">…<span class="visually-hidden">(opens in a new tab)</span></a>` repeated 5× | **New helper** `external_link()` in `site/inc/bootstrap.php:65` |
| 5.2 | `site/contact.php:91–93` (old) | Handles `@Xazzart`, `@xazaart`, `github.com/Xazaart` hard-coded in the template, URLs separately in config | **`SOCIAL_LINKS`** (`site/inc/bootstrap.php:33`) now holds `[url, handle]`; contact list is a loop (`contact.php:99`) |
| 5.3 | `site/contact.php:144, 151, 158` | Error paragraph under each field repeated 3× with the same ternaries | **New helper** `field_error()` (`contact.php:81`) |
| 5.4 | `site/contact.php:134` | Honeypot label "Website" is the only untranslated text | **Kept on purpose**, comment added (hidden from people and screen readers) |
| 5.5 | `site/inc/header.php` / `footer.php` | `<head>`, navigation, language switcher and footer already single functions (`render_header`, `language_switcher`, `picture`, `render_footer`) | No further change |

## Verification after fixes
- `php -l` on all PHP files — no syntax errors
- `php tools/check_i18n.php` — `RESULT: OK — all languages complete` (154 keys)
- `php tests/check_i18n.php` — 6/6 PASS
- `node tests/e2e.cjs` — **19/19 PASS** (21 page × language combinations, 3 viewports, axe-core 0 violations, form, XSS, CSRF, 404, headers, page weight)
