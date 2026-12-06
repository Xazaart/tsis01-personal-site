# Software design (T3)

Inputs: [`requirements.md`](requirements.md), [`privacy.md`](privacy.md),
[`../DESIGN.md`](../DESIGN.md) (visual design system).
Diagram sources (editable Mermaid): [`diagrams/`](diagrams/) — rendered SVG/PNG
next to each `.mmd` file.

## 1. Sitemap

Source: [`diagrams/sitemap.mmd`](diagrams/sitemap.mmd)

Seven pages — one per content area of the brief. The language switcher and the
same 7-item navigation are on every page.

```
                 ┌──────── Language switcher on every page: ҚАЗ | РУС | ENG ────────┐
                 │        (link = same page, other language: page.php?lang=xx)      │
                 ▼                                                                  ▼
Home  /  ───────┬──> Education   /education.php   KBTU · major · year · previous school
(intro + cards)  ├──> Subjects    /subjects.php    5 completed subjects with descriptions
                 ├──> Activities  /activities.php  Hobbies #hobbies · Achievements #achievements
                 │                                  · Extracurricular #extracurricular
                 ├──> Projects    /projects.php    Projects #projects · Skills #skills · GitHub link
                 ├──> Plans       /plans.php       Study #study · Career #career
                 └──> Contact     /contact.php     Links #links · Form #write · Privacy #privacy
404 page  /404.php  (any unknown URL; link back to Home)
```

| Brief area | Page | Requirement |
|---|---|---|
| Home (intro + language selector) | `/` | FR-01, FR-02 |
| Education | `/education.php` | FR-04 |
| Subjects | `/subjects.php` | FR-05 |
| Activities (hobbies, achievements, extracurricular) | `/activities.php` | FR-06 |
| Projects (and skills) | `/projects.php` | FR-07 |
| Plans | `/plans.php` | FR-07 |
| Contact + privacy | `/contact.php`, `#privacy` (also linked from every footer) | FR-08–FR-10 |

## 2. Low-fidelity wireframes

### 2.1 Home — desktop (1280px)
```
┌──────────────────────────────────────────────────────────────────────────────────────────┐
│  ┌──────────────────────┐ │                                                              │
│  │   ( avatar 112px )   │ │  HELLO (eyebrow)                                             │
│  │                      │ │  Hi, I'm Arsen                              (h1, 40px)       │
│  │  Arsen Abilmazhin    │ │  Lead paragraph: 3rd-year IS student at KBTU, Python, C++,   │
│  │  IS student, KBTU    │ │  Java, SQL, wants to become a backend developer.             │
│  │                      │ │  Second paragraph: cooking & baking; site in 3 languages.    │
│  │ [ҚАЗ][РУС][ENG]      │ │  [ Get in touch ]  (primary button)                          │
│  │                      │ │                                                              │
│  │ ▌Home     (current)  │ │  ┌────────────────────────────────────────────────────────┐  │
│  │  Education           │ │  │                                                        │  │
│  │  Interests           │ │  │            PHOTO: Arsen at a laptop (16:9)             │  │
│  │  Skills & plans      │ │  │                                                        │  │
│  │  Contact             │ │  └────────────────────────────────────────────────────────┘  │
│  │                      │ │                                                              │
│  │                      │ │  On this site (h2)                                           │
│  │                      │ │  ┌────────────────────────┐  ┌────────────────────────┐      │
│  │                      │ │  │ Education              │  │ Interests              │      │
│  │                      │ │  │ KBTU, major, school…   │  │ Hobby, achievement…    │      │
│  │                      │ │  └────────────────────────┘  └────────────────────────┘      │
│  │                      │ │  ┌────────────────────────┐  ┌────────────────────────┐      │
│  │ GitHub Telegram Insta│ │  │ Skills & plans         │  │ Contact                │      │
│  └──────────────────────┘ │  └────────────────────────┘  └────────────────────────┘      │
│   sticky sidebar 280px    │  ───────────────────────────────────────────────────────     │
│                           │  Last updated · Privacy · Built with PHP · © 2026            │
└──────────────────────────────────────────────────────────────────────────────────────────┘
   content column ≤ 720px, 48px gap
```

### 2.2 Home — mobile (375px)
```
┌───────────────────────────────────┐
│ (o) Arsen Abilmazhin   [≡ Menu]   │  ← sticky top bar
│ [ҚАЗ][РУС][ENG]                   │  ← switcher always visible
├───────────────────────────────────┤
│  (menu opens here as a full-width │
│   list: Home / Education / …)     │
├───────────────────────────────────┤
│ HELLO                             │
│ Hi, I'm Arsen          (h1 30px)  │
│ Lead paragraph …                  │
│ Second paragraph …                │
│ [ Get in touch ]                  │
│ ┌───────────────────────────────┐ │
│ │      PHOTO (full width)       │ │
│ └───────────────────────────────┘ │
│ On this site                      │
│ ┌───────────────────────────────┐ │
│ │ Education                     │ │
│ │ KBTU, major, school …         │ │
│ └───────────────────────────────┘ │
│ ┌───────────────────────────────┐ │
│ │ Interests …                   │ │  cards 1-up
│ └───────────────────────────────┘ │
│ …                                 │
│ Last updated · Privacy · ©        │
└───────────────────────────────────┘
```

### 2.3 Education — desktop (1280px)
```
┌──────────────────────────────────────────────────────────────────────────────────────────┐
│  [ sidebar as on Home,   │  Education                                         (h1)       │
│    "Education" current ] │  I study at KBTU; before that Gymnasium No. 15 …   (lead)     │
│                          │                                                               │
│                          │  2024 — present                                               │
│                          │  ●── UNIVERSITY                                               │
│                          │  │   Kazakh-British Technical University (KBTU)   (h3)        │
│                          │  │   School of Information Technology and Engineering         │
│                          │  │   Major: Information Systems · 3rd year                    │
│                          │  │                                                            │
│                          │  │  2011 — 2024                                               │
│                          │  ●── PREVIOUS SCHOOL                                          │
│                          │      Gymnasium No. 15, Almaty                                 │
│                          │                                                               │
│                          │  Completed subjects (h2)                                      │
│                          │  ┌──────────────────────────┐ ┌──────────────────────────┐    │
│                          │  │ Programming Principles…  │ │ Databases                │    │
│                          │  │ one-sentence description │ │ one-sentence description │    │
│                          │  └──────────────────────────┘ └──────────────────────────┘    │
│                          │  ┌──────────────────────────┐ ┌──────────────────────────┐    │
│                          │  │ Algorithms               │ │ OOP                      │    │
│                          │  └──────────────────────────┘ └──────────────────────────┘    │
│                          │  ┌──────────────────────────┐                                 │
│                          │  │ Computer Networks        │                                 │
│                          │  └──────────────────────────┘                                 │
└──────────────────────────────────────────────────────────────────────────────────────────┘
```

### 2.4 Education — mobile (375px)
```
┌───────────────────────────────────┐
│ (o) Arsen Abilmazhin   [≡ Menu]   │
│ [ҚАЗ][РУС][ENG]                   │
├───────────────────────────────────┤
│ Education                         │
│ lead …                            │
│ 2024 — present                    │
│ ●─ UNIVERSITY                     │
│ │  KBTU (h3)                      │
│ │  School of IT and Engineering   │
│ │  Major: Information Systems     │
│ │  3rd year                       │
│ ●─ PREVIOUS SCHOOL  2011 — 2024   │
│    Gymnasium No. 15, Almaty       │
│ Completed subjects                │
│ ┌───────────────────────────────┐ │
│ │ Programming Principles 1 & 2  │ │
│ │ description …                 │ │
│ └───────────────────────────────┘ │
│ ┌───────────────────────────────┐ │
│ │ Databases …                   │ │  cards 1-up
│ └───────────────────────────────┘ │
│ …                                 │
└───────────────────────────────────┘
```

Rendered screenshots of the implemented pages: [`screenshots/`](screenshots/).

## 3. Architecture

**Style:** server-rendered multi-page website, PHP 8 templates, no framework,
no database. Progressive enhancement: everything works without JavaScript;
`main.js` only adds the mobile menu toggle, reveal animations and instant form
feedback.

```
Browser ──HTTPS──> InfinityFree (Apache + PHP 8)
                     .htaccess  → HTTPS redirect, deny inc/ & lang/, 404, headers, caching
                     page.php   → inc/bootstrap.php → inc/i18n.php → lang/{kk|ru|en}.php
                                                    → inc/header.php / inc/footer.php
                     assets/    → CSS, JS, fonts, images (static, cached)
```

Component diagram: [`diagrams/components.mmd`](diagrams/components.mmd)

| Component | Responsibility |
|---|---|
| Pages (`index.php`, `education.php`, `subjects.php`, `activities.php`, `projects.php`, `plans.php`, `contact.php`, `404.php`) | Page-specific markup only; every string comes from `t()` |
| `inc/bootstrap.php` | Config (languages, pages, social links, owner e-mail), security headers, `e()` escaping, loads the other partials |
| `inc/i18n.php` | Language detection (whitelist), cookie, `t()` (escaped via htmlspecialchars), `t_raw()`, `tl()`; missing key → English fallback + `error_log`; URL builder `page_url()` |
| `inc/header.php` | `<head>` (title, description, canonical, hreflang), sidebar, navigation, language switcher, `picture()` helper |
| `inc/footer.php` | Footer, closes the document |
| `lang/kk.php`, `lang/ru.php`, `lang/en.php` | All user-facing text as PHP arrays with identical keys |
| `contact.php` (form logic) | Session CSRF token, honeypot, server-side validation, mailto: draft |
| `assets/` | `style.css` (DESIGN.md tokens), `fonts.css` + Inter woff2, `main.js`, optimised WebP/JPEG images |
| `.htaccess` | HTTPS, access rules, error pages, headers, caching |

### 3.1 Page structure
Every page has the same skeleton (semantic HTML, one `h1`):
`skip link → <header class="sidebar"> (identity, menu button, language switcher, <nav>, profile links) → <main id="main"> (page content in <section>s with h2) → <footer>`.

### 3.2 Navigation
- Main navigation with 7 items on every page, current item marked with
  `aria-current="page"` (tested, T-08).
- Desktop ≥ 1024px: sticky left sidebar. Tablet 640–1023px: horizontal nav in
  the top header. Mobile < 640px: menu button (`aria-expanded`) opens the list;
  without JS the list is always visible.
- Every page links to the privacy statement from the footer; Home has cards for
  all sections; a skip link jumps to `<main>`.

### 3.3 Language switching
Sequence diagram: [`diagrams/usecase.mmd`](diagrams/usecase.mmd)

1. Each switcher item is a **real link to the same page** in another language:
   `/education.php?lang=kk` — works without JS, can be bookmarked and shared.
2. `detect_lang()` order: `?lang=` → cookie `lang` → `Accept-Language` header
   → default `kk`.
3. **Whitelist:** only `kk | ru | en` are accepted (`in_array(..., true)`); any
   other value is ignored, so the value can never reach a file path
   (`lang/{$LANG}.php`) unchecked.
4. A valid `?lang=` sets the cookie `lang` (1 year, `HttpOnly`, `Secure` on
   HTTPS, `SameSite=Lax`) so later pages keep the language (T-07).
5. All internal links carry `?lang=` of the current language; `<html lang>`,
   `<title>`, meta description, `og:locale`, `hreflang` alternates and the
   canonical URL are set per language.

### 3.4 Storage
- **No database.** Content is static and small (~140 strings per language).
- Texts are PHP arrays in `lang/*.php` (`return [...]`), loaded once per request
  (English loaded additionally only if a key is missing);
  `tools/check_i18n.php` verifies identical keys in all languages.
- Visitor data: nothing is stored. The only state is the language cookie and a
  PHP session holding the CSRF token for the contact form.
- Source of truth for facts: `docs/content.md`; backup: git repository.

## 4. Design decisions and trade-offs

### D-1. PHP templates + language arrays vs. static pages per folder vs. JS translation
| Option | Pros | Cons |
|---|---|---|
| **A. PHP templates + `lang/*.php` (chosen)** | One template per page → structure is identical in all languages (Task 5); text separated from markup; correct `<html lang>`, titles and meta per language rendered on the server; works without JS; no build step; PHP is available on InfinityFree | Needs PHP locally to run; small runtime cost per request; URLs use `?lang=` instead of `/kk/` paths |
| B. Static HTML copies in `/kk/`, `/ru/`, `/en/` | Fastest, works on any host, clean URLs | 3× duplicated markup → layouts drift apart; every change made three times; text mixed with HTML |
| C. One HTML page, JS swaps text from JSON | Single file, instant switching | Content invisible without JS and to search engines; `<html lang>` and metadata wrong on first load; accessibility tools may read the wrong language |

**Decision:** A — best maintainability (NFR-07) and correct language metadata
(NFR-09) at the cost of needing PHP.

### D-2. Contact: links + validated form → mailto vs. a form that sends e-mail from the server
| Option | Pros | Cons |
|---|---|---|
| **A. Profile links + form that validates on the server and opens a mailto: draft (chosen)** | No visitor data stored or sent by the site (privacy, NFR-04); no SMTP password in the repository; works on free InfinityFree where `mail()` is disabled; still exercises server-side validation, CSRF and translated errors | The visitor needs an e-mail app; one extra click; owner gets no message if the visitor doesn't press "send" |
| B. Form sends e-mail via SMTP (e.g. PHPMailer + Gmail app password) | One-click experience | Requires storing an SMTP secret on the host; spam/abuse risk; extra dependency; free hosting restrictions |
| C. Third-party form service (Formspree etc.) | Easy | Visitor data goes to a third party; external requests break the "no third parties" rule and CSP |
| D. Only links, no form | Simplest | No form to test (assignment lists form tests and validation messages) |

**Decision:** A.

### D-3. Self-hosted font vs. Google Fonts CDN
Self-hosting Inter (3 woff2 subsets, ~93 KB) avoids sending visitor IPs to a
third party and keeps CSP `default-src 'self'`; trade-off — fonts must be
updated manually.

### D-4. One page per content area (7 pages) vs. fewer pages with anchors
The first design grouped Subjects/Projects/Plans as anchored sections on 5 pages.
After review against the brief ("Home, Education, Subjects, Activities, Projects,
Plans, Contact") it was changed to **7 pages**: each required area has its own URL,
title and meta description in three languages, which is easier to verify and to
link. Trade-off — some pages are short (Projects has no public projects yet,
Plans has two paragraphs), and the menu has 7 items, so on tablets it wraps to
two lines.

### D-5. Visual redesign after owner feedback (v1 light/teal → v2 dark "Autumn shell")
| Option | Pros | Cons |
|---|---|---|
| Keep v1 (white, teal, text-first) | Already tested; highest contrast | Owner did not like it |
| **v2: dark app shell + masonry, autumn palette (chosen)** | Matches the owner's taste (Pinterest/Spotify-like, autumn colours); photos stand out on dark panels; same HTML, only CSS + 3 small markup hooks (`data-page`, masonry class, decorative cover tile) | Dark themes need careful contrast (all pairs re-measured, axe 0 violations); masonry columns read top-to-bottom per column |
| Copy Spotify/Pinterest colours directly | Instantly recognisable | Brand imitation; owner explicitly asked for different colours |

**Decision:** v2 — see `DESIGN.md` v2.0. Content, structure, URLs and texts unchanged.

## 5. Reused components and licences

| Component | Used for | Licence | Location / credit |
|---|---|---|---|
| VoltAgent/awesome-design-md (`notion` DESIGN.md → v1; `spotify` + `pinterest` DESIGN.md → v2 layout ideas) | Basis for `DESIGN.md` tokens and rules (adapted; brand colours, logos and fonts removed) | MIT | README → Credits |
| Inter typeface (Rasmus Andersson) | All text, incl. Kazakh Cyrillic | SIL OFL 1.1 | `site/assets/fonts/`, `fonts.css` header |
| Icons | **None used** (text links, CSS-only menu icon). If added: Lucide | ISC | — |
| PHP 8 standard library | Runtime | PHP License | — |
| puppeteer-core (dev only, not deployed) | Automated browser tests | Apache-2.0 | `tests/e2e.cjs` |
| axe-core (dev only, not deployed) | Accessibility checks | MPL-2.0 | `tests/e2e.cjs` |
| Mermaid (dev only, not deployed) | Rendering diagrams | MIT | `docs/diagrams/` |
| Own code | Templates, CSS, JS | MIT | `LICENSE` |
| Own photos and texts | Content | © Arsen Abilmazhin | `LICENSE` note |
