# TSIS #01 — Personal multilingual website

| | |
|---|---|
| ФИО | Arsen Abilmazhin |
| ID | указан только в PDF-версии для сдачи (не публикуется в репозитории) |
| Курс | Software Engineering — TSIS #01; KBTU, School of Information Technology and Engineering, Information Systems, 3rd year |
| Дата | 06.12.2026 |
| Платформа vibe coding | Claude Code |
| Модель | Claude Opus 5.5 |

<div style="page-break-after: always"></div>

## Содержание
1. Требования и бэклог (T1)
2. Контент, приватность и этика (T2)
3. Дизайн, UML, решения (T3)
4. Реализация и AI-workflow (T4, T7)
5. Мультиязычность (T5)
6. Тестирование и трассируемость (T6)
7. Агентное ревью (T7)
8. Запуск (T8)
9. Рефлексия
- Приложение: лицензии


## 1. Требования и бэклог (T1)

*Источник: `docs/requirements.md`*

### 1. Context
| Item | Value |
|---|---|
| Product | Personal portfolio website of Arsen Abilmazhin |
| Owner / developer | Arsen Abilmazhin (KBTU, School of Information Technology and Engineering, Information Systems, 3rd year) |
| Course | Software Engineering — TSIS #01 |
| Hosting | InfinityFree, free subdomain, HTTPS |

### 2. Target audience and user goals
| Audience | Goal on the site |
|---|---|
| Teacher / assessor | Check the required content, languages, quality and engineering evidence |
| Recruiters / backend team leads (e.g. at Plata) | Quickly understand education, skills and how to get in touch |
| Classmates, KBTU community | Learn who Arsen is, his interests, contact him |
| Kazakh-, Russian- and English-speaking visitors | Read the same content in their preferred language |

### 3. Scope
**In scope:** Home, Education (KBTU, major, previous school, completed subjects),
Subjects, Activities (hobbies, achievement, extracurricular), Projects, Plans, Contact
(links, contact form, privacy statement), 404 page; kk/ru/en; responsive; accessible.

**Exclusions (out of scope):** login/authentication and private areas, database,
blog/CMS, comments, analytics/trackers, payment, custom domain purchase,
publishing grades, documents, phone number, home address or ID numbers.

### 4. Constraints
- Free InfinityFree hosting: PHP 8, no paid features, `mail()` is not available on
  free plans, limited resources, occasional downtime.
- No purchases (hosting, domains, AI subscriptions).
- Individual work; only truthful information.
- Deadline: 06.12.2026 23:59:59.

### 5. Risks
| ID | Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|---|
| R-01 | Oversharing personal data | M | H | Content classification (privacy.md), no phone/address/grades |
| R-02 | Incorrect Kazakh/Russian translation | M | M | Owner reviews every string; native speaker check |
| R-03 | AI invents facts | M | H | AGENTS.md rule "no invented facts", manual content review |
| R-04 | Hosting downtime / SSL delay | M | M | Test early, keep source in git as backup |
| R-05 | Contact form abuse (spam, injection) | M | M | Server validation, CSRF token, honeypot, escaping, no storage |
| R-06 | Deadline is tight | H | H | Prioritised backlog, MVP first |

### 6. Functional requirements
| ID | Requirement | Priority |
|---|---|---|
| FR-01 | The home page shows the owner's name, photo, short introduction and links to all sections. | Must |
| FR-02 | Every page has a language switcher (Қазақша / Русский / English) that opens the **same page** in the chosen language. | Must |
| FR-03 | The chosen language is remembered (cookie) and also reflected in the URL (`?lang=`), so links can be shared. | Should |
| FR-04 | Education page shows KBTU, school/faculty, major, year of study and the previous school. | Must |
| FR-05 | Subjects page lists completed subjects with an accurate one-sentence description. | Must |
| FR-06 | Activities page shows hobbies (cooking, baking), the 2023 grant achievement and extracurricular activities. | Must |
| FR-07 | Projects page shows skills evidenced by coursework and a GitHub link; Plans page shows future career plans. | Must |
| FR-08 | Contact page shows professional links (GitHub, Telegram, Instagram, e-mail). | Must |
| FR-09 | Contact page has a form (name, e-mail, message) with server-side validation and translated error messages; a valid submission prepares an e-mail to the owner without storing data on the server. | Should |
| FR-10 | The site shows a short privacy statement in every language. | Must |
| FR-11 | Unknown URLs show a translated 404 page with a link home. | Should |
| FR-12 | The main navigation is available on every page and marks the current page. | Must |

### 7. Non-functional requirements
| ID | Category | Requirement (measurable) |
|---|---|---|
| NFR-01 | Responsiveness | No horizontal scrolling from 320px to 1920px width; layouts at <640, 640–1023, ≥1024px. |
| NFR-02 | Usability | Any section is reachable in ≤ 2 clicks from any page; switching language keeps the current page. |
| NFR-03 | Accessibility | WCAG 2.1 AA (also checked against 2.2 AA rules): text contrast ≥ 4.5:1, alt text for all images, keyboard navigation with visible focus, `lang` attribute, labelled form fields; Lighthouse Accessibility ≥ 90. |
| NFR-04 | Privacy | No phone, address, grades, ID numbers or documents; no third-party trackers, fonts or CDNs; form data is not stored. |
| NFR-05 | Security | HTTPS only (redirect); all output escaped; input validated server-side; CSRF token on form; security headers; no secrets in the repository. |
| NFR-06 | Performance | Each page ≤ 1 MB total transfer; images resized/compressed (≤ 200 KB each); Lighthouse Performance ≥ 85 on desktop. |
| NFR-07 | Maintainability | All text in `site/lang/*.php` with identical keys; shared layout partials; no framework; code documented in AGENTS.md / README.md. |
| NFR-08 | Compatibility | Works in current Chrome, Firefox, Edge and mobile Safari/Chrome; content readable without JavaScript. |
| NFR-09 | Encoding / i18n | UTF-8 everywhere; Kazakh letters ә ғ қ ң ө ұ ү һ і display correctly on the deployed site. |

### 8. User stories and acceptance criteria
**US-01 — First impression.** As a recruiter, I want to see who Arsen is on the first screen so that I can decide whether to read more.
- **AC-01** Given I open the home page, when it loads, then I see the name, photo, a one-paragraph introduction and links to all sections. *(FR-01, FR-12)*

**US-02 — Language.** As a Kazakh-speaking visitor, I want to switch the site to Kazakh on any page so that I can read in my language without getting lost.
- **AC-02** Given I am on any page in Russian, when I click "Қазақша", then the same page opens in Kazakh and `<html lang="kk">` is set. *(FR-02)*
- **AC-03** Given I chose English, when I open another page via the menu or return later, then it is shown in English. *(FR-03)*

**US-03 — Education.** As a teacher, I want to see the university, major and previous school so that I can check the required content.
- **AC-04** Given I open Education, when I read it, then KBTU, the school/faculty, Information Systems, year of study and Gymnasium No. 15 (Almaty) are shown. *(FR-04)*
- **AC-05** Given I open Subjects, when I look at the list, then each listed subject has a short description of what was learned. *(FR-05)*

**US-04 — Personality.** As a classmate, I want to learn about Arsen's hobbies and achievements so that I know him better.
- **AC-06** Given I open Activities, then I see cooking/baking with a photo, the 2023 grant with a photo and the extracurricular section. *(FR-06)*

**US-05 — Skills and plans.** As a backend team lead, I want to see skills and career plans so that I can assess fit.
- **AC-07** Given I open Projects and Plans, then I see skills linked to courses, a working GitHub link and the plan to become a backend developer at Plata. *(FR-07)*

**US-06 — Contact.** As a recruiter, I want to contact Arsen easily without the site exposing unnecessary data.
- **AC-08** Given I open Contact, then GitHub, Telegram, Instagram and e-mail links are shown and open correctly. *(FR-08)*
- **AC-09** Given I submit the form with an empty name or invalid e-mail, then I see a translated error next to the field and my input is kept. *(FR-09)*
- **AC-10** Given I submit valid data, then a confirmation is shown and an e-mail draft to the owner can be opened; nothing is stored on the server. *(FR-09, NFR-04)*

**US-07 — Mobile & accessibility.** As a phone or keyboard user, I want the site to be easy to use on my device.
- **AC-11** Given a 360px-wide screen, when I open any page, then there is no horizontal scroll and the menu opens with a button. *(NFR-01)*
- **AC-12** Given I use only the keyboard, when I press Tab, then a skip link appears first and every link/button shows a visible focus ring. *(NFR-03)*

**US-08 — Trust & safety.** As a visitor, I want to know what data the site collects.
- **AC-13** Given any page, when I follow the privacy link in the footer, then I read a privacy statement in the current language. *(FR-10, NFR-04)*
- **AC-14** Given I open `http://` or a non-existent page, then I am redirected to HTTPS / I see the translated 404 page. *(FR-11, NFR-05)*

### 9. Prioritised backlog (MoSCoW, story points)
| # | Item | Stories / requirements | MoSCoW | SP | Iteration |
|---|---|---|---|---|---|
| B-01 | Page structure, shared layout, navigation | US-01, FR-01, FR-12 | Must | 3 | 1 — MVP |
| B-02 | i18n mechanism (`lang/*.php`, `?lang=`, cookie) + language switcher | US-02, FR-02, FR-03 | Must | 5 | 1 — MVP |
| B-03 | Home + Education content in kk/ru/en | US-01, US-03, FR-04, FR-05 | Must | 3 | 1 — MVP |
| B-04 | Activities + Projects + Plans content in kk/ru/en | US-04, US-05, FR-06, FR-07 | Must | 3 | 1 — MVP |
| B-05 | Contact links + privacy statement | US-06, US-08, FR-08, FR-10 | Must | 2 | 1 — MVP |
| B-06 | Responsive layout (<640 / 640–1023 / ≥1024) | US-07, NFR-01 | Must | 3 | 1 — MVP |
| B-07 | Accessibility pass: skip link, focus, alt, contrast, axe-core | US-07, NFR-03 | Must | 3 | 2 — Quality |
| B-08 | Contact form with server validation, CSRF, honeypot | US-06, FR-09, NFR-05 | Should | 5 | 2 — Quality |
| B-09 | 404 page, `.htaccess` (HTTPS, headers, deny internals) | US-08, FR-11, NFR-05 | Should | 2 | 2 — Quality |
| B-10 | Automated tests + traceability + manual user test | all AC | Must | 5 | 2 — Quality |
| B-11 | Image optimisation, self-hosted fonts | NFR-06 | Should | 2 | 2 — Quality |
| B-12 | Reveal-on-scroll animations with reduced-motion support | NFR-03 | Could | 1 | 2 — Quality |
| B-13 | Deployment to InfinityFree + launch checks | NFR-05, NFR-09 | Must | 3 | 2 — Quality |
| B-14 | Login / private photo area | — | Won't (this release) | — | — |
| B-15 | Blog, CMS, database, analytics | — | Won't | — | — |

**Iteration 1 — MVP (structure, content, languages):** B-01…B-06, 19 SP.
**Iteration 2 — Quality (accessibility, security, tests, animations, launch):** B-07…B-13, 21 SP.

### 10. Changes after iterations / checkpoints
*No teacher supervision checkpoints were held (confirmed by the owner, 06.12.2026).*

| Checkpoint / iteration | Date | Feedback received | What changed | Affected IDs |
|---|---|---|---|---|
| Checkpoint #01 — Requirements | — | Not held | — | — |
| Checkpoint #02 — Design | — | Not held | — | — |
| Iteration 1 — MVP done | | | | |
| Checkpoint #03 — Prototype | — | Not held | — | — |
| Checkpoint #04 — Quality | — | Not held | — | — |
| Iteration 2 — Quality done | | | | |
| Checkpoint #05 — Launch | — | Not held | — | — |
| Owner feedback after deployment | 06.12.2026 | "The design did not appeal; make it like Pinterest/Spotify in autumn colours, not their original colours" | Visual redesign: `DESIGN.md` v2 "Autumn shell", new `style.css`; content and structure unchanged (design.md D-5) | NFR-01, NFR-03, B-06, B-07 |
| Owner feedback after deployment | 06.12.2026 | "Improve the texts, make them longer" | 25 strings expanded in kk/ru/en (same keys, no new facts; confirmed by the owner, see i18n-review.md); CSS/JS links get a version parameter so browsers do not keep the old design from cache | NFR-07, B-03, B-04 |


## 2. Контент, приватность и этика (T2)

*Источник: `docs/privacy.md`*

Sources: [`content.md`](docs/content.md) (owner-provided facts) and
[`requirements.md`](docs/requirements.md). Last review: 06.12.2026.

### 1. Content inventory

Translation status: **✔ done** = text exists in `site/lang/{kk,ru,en}.php` and is
covered by `tools/check_i18n.php`. **Owner review** of all kk/ru texts by Arsen
(native Kazakh speaker, fluent Russian): Kazakh rows flagged for review confirmed on 06.12.2026 (see `i18n-review.md`, Owner sign-off).

| Content item | Page | KK | RU | EN | Translation status |
|---|---|---|---|---|---|
| Name, role line, avatar alt text | all (sidebar) | ✔ | ✔ | ✔ | done |
| Navigation labels (5), skip link, menu button, language names | all | ✔ | ✔ | ✔ | done |
| Page titles + meta descriptions (6 pages incl. 404) | all | ✔ | ✔ | ✔ | done |
| Greeting, introduction (2 paragraphs), photo alt, CTA | Home | ✔ | ✔ | ✔ | done |
| "On this site" cards (4 descriptions) | Home | ✔ | ✔ | ✔ | done |
| KBTU name, school, major, year, period | Education | ✔ | ✔ | ✔ | done |
| Previous school (Gymnasium No. 15, Almaty, 2011–2024) | Education | ✔ | ✔ | ✔ | done |
| Completed subjects (5 names + descriptions) | Education | ✔ | ✔ | ✔ | done |
| Hobby text, photo alt, caption | Interests | ✔ | ✔ | ✔ | done |
| Achievement (grant 2023), photo alt, caption | Interests | ✔ | ✔ | ✔ | done |
| Extracurricular statement | Interests | ✔ | ✔ | ✔ | done |
| Skills (5) with source course | Skills & plans | ✔ | ✔ | ✔ | done |
| Projects statement + GitHub link | Skills & plans | ✔ | ✔ | ✔ | done |
| Future plans (backend developer at Plata) | Skills & plans | ✔ | ✔ | ✔ | done |
| Contact labels + links | Contact | ✔ | ✔ | ✔ | done (handles/URLs are language-neutral) |
| Form labels, hint, button, 8 validation messages, success text | Contact | ✔ | ✔ | ✔ | done, tested (T-12, T-13) |
| Privacy statement (5 points) | Contact `#privacy` | ✔ | ✔ | ✔ | done |
| Footer (updated date, privacy link, built-with) | all | ✔ | ✔ | ✔ | done |
| 404 title, text, back link | 404 | ✔ | ✔ | ✔ | done |

Total at the time of the inventory: 141 translation keys; after the 7-page split and later edits: 154 keys, identical in all three files (automated check).

### 2. Asset register

| Asset | File(s) | Source | Owner | Licence / permission |
|---|---|---|---|---|
| Photo of Arsen at a laptop | `img/arsen-laptop.*`, `img/avatar.*` (crop) | Owner's personal photo | Arsen Abilmazhin | © owner, all rights reserved; published by the owner |
| Cooking / baking photo | `img/baking.*` | Taken by Arsen | Arsen Abilmazhin | © owner, all rights reserved |
| Grant photo (3 people, certificate) | `img/grant-2023.*` | Owner's personal photo | Arsen Abilmazhin (photo); the two friends own their likeness | **Permission required** — permission from both friends confirmed by the owner on 06.12.2026. Certificate text is not legible at the published resolution |
| Favicon "AA" | `img/favicon.svg` | Created for this project | Arsen Abilmazhin | MIT (part of the code) |
| Inter typeface | `assets/fonts/inter-var-*.woff2` | rsms.me/inter via Google Fonts, self-hosted | Rasmus Andersson | SIL Open Font License 1.1 |
| Design system basis | `DESIGN.md` | VoltAgent/awesome-design-md (`notion` entry for v1; `spotify` and `pinterest` entries for v2), adapted | VoltAgent | MIT (credited in README) |
| Icons | — | **None used.** Social links are text links; the menu icon is pure CSS | — | If icons are added later: Lucide (ISC) or Tabler Icons (MIT) only |
| Certificates / documents | — | **Not published** (assignment forbids documents) | — | — |
| External embeds, CDNs, analytics | — | **None** — everything is served from the own domain | — | — |
| Hosting | InfinityFree | — | iFastNet | Free plan terms of service |

### 3. Classification of personal details

| Detail | Class | Reason |
|---|---|---|
| Full name (Arsen Abilmazhin / Әбілмәжін) | **Public** | Needed to identify the author of a portfolio |
| Patronymic | **Omitted** | Not needed; reduces identifiability |
| Photo of Arsen | **Public** | Owner's choice; normal for a portfolio |
| University, school/faculty, major, year | **Public** | Required content |
| Previous school (Gymnasium No. 15, Almaty) and years | **Public** | Required content; school name is not a home address |
| Completed subjects | **Public** | Required content |
| Grades, GPA, transcripts | **Omitted** | Forbidden by assignment; sensitive |
| Grant certificate (document) | **Omitted** as a document | Only shown incidentally in a photo, not legible |
| Grant fact (2023) | **Public** | Achievement; stated without inventing details (amount, organiser not given) |
| Hobby (cooking, baking) | **Public** | Required content |
| Career plan (Plata, backend) | **Public** | Required content; owner's choice |
| E-mail address | **Public** | Owner's choice as contact method (see §5) |
| Telegram, Instagram, GitHub handles | **Public** | Professional/social links chosen by owner |
| Phone number | **Omitted** | Forbidden; spam/abuse risk |
| Home address, city district | **Omitted** | Forbidden; physical safety |
| ID numbers (IIN, student ID), date of birth | **Omitted** | Identity-theft risk |
| Two friends in the grant photo | **Public — permission required** | Other people: published only with their consent (obtained); names not published |
| Visitors' form input (name, e-mail, message) | **Private** — not stored | Processed only in memory to build an e-mail draft; never saved or logged by the app |
| Language cookie, session cookie | **Private** (technical) | Stored only in the visitor's browser; disclosed in the privacy statement |

### 4. Privacy and ethics risk assessment

| ID | Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|---|
| E-01 | **Oversharing** — publishing details that enable stalking or identity theft | Medium | High | Classification table above; no phone, address, IDs, grades, documents, patronymic; photos re-encoded without EXIF/GPS metadata |
| E-02 | **Other people's privacy** — friends in the grant photo | Medium | Medium | Their permission obtained; names not published; photo will be removed on request |
| E-03 | **Copyright** — using images, fonts or code without a licence | Low | Medium | Only own photos; Inter under OFL; DESIGN.md basis under MIT with credit; no stock images or third-party icons; asset register kept up to date |
| E-04 | **False claims** — AI adds achievements, skills or details that are not true | Medium | High | `AGENTS.md` rule "no invented facts"; all texts traced to `content.md`; owner reviews every page before release; grant described exactly as stated, without inventing the organiser or amount |
| E-05 | **Bias / tone in generated text** — exaggerated, generic or stereotyped wording; uneven quality between languages | Medium | Medium | Plain factual tone; same structure and meaning in kk/ru/en; Kazakh reviewed by the native-speaking owner; no comparisons with other people |
| E-06 | **Account security** — takeover of GitHub, InfinityFree or e-mail leads to site defacement or data leak | Medium | High | Enable 2FA on GitHub and the Google account (**done** — confirmed by the owner on 06.12.2026); unique passwords from a password manager for InfinityFree, FTP and e-mail; FTP password never committed (`.gitignore` blocks `.env`/credentials); no passwords in the submission |
| E-07 | **Visitor data** — contact form collects personal data | Low | Medium | Form stores nothing; CSRF + honeypot; HTTPS; privacy statement explains processing |
| E-08 | **Third-party tracking** | Low | Low | No CDNs, analytics, embeds or external fonts; CSP `default-src 'self'` |
| E-09 | **Hosting logs** — InfinityFree keeps IP logs | High | Low | Disclosed in the privacy statement; outside the owner's control |

### 5. Contact method without unnecessary data

| Option | Data exposed | Decision |
|---|---|---|
| Phone number | Phone (spam, calls, messenger lookup) | **Rejected** |
| Personal e-mail `abilmazinarsen@gmail.com` | E-mail address only | **Used — owner's choice.** Recommended improvement: create a separate address only for the website (e.g. a new Gmail alias account) and replace `OWNER_EMAIL` in `site/includes/bootstrap.php` |
| Contact form | Nothing published; visitor's own mail app sends the message | **Used** — no server-side storage |
| GitHub `Xazaart` | Public profile | **Used** — professional link |
| Telegram `@Xazzart` | Username (phone number hidden if Telegram privacy setting "Phone number → Nobody" is on) | **Used** — owner set "Phone number → Nobody" on 06.12.2026 |
| Instagram `@xazaart` | Public profile | **Used** — owner's choice; consider making the account private or professional |
| LinkedIn | — | Recommended to add later as a professional link (not created yet) |


## 3. Дизайн, UML, решения (T3)

*Источник: `docs/design.md` (§3.3 → раздел 5, §5 → Приложение), `docs/diagrams/*.mmd`*

Inputs: [`requirements.md`](docs/requirements.md), [`privacy.md`](docs/privacy.md),
[`../DESIGN.md`](DESIGN.md) (visual design system).
Diagram sources (editable Mermaid): [`diagrams/`](docs/diagrams/) — rendered SVG/PNG
next to each `.mmd` file.

### 1. Sitemap

Source: [`diagrams/sitemap.mmd`](docs/diagrams/sitemap.mmd)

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

### 2. Low-fidelity wireframes

#### 2.1 Home — desktop (1280px)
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

#### 2.2 Home — mobile (375px)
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

#### 2.3 Education — desktop (1280px)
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

#### 2.4 Education — mobile (375px)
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

Rendered screenshots of the implemented pages: [`screenshots/`](docs/screenshots/).

### 3. Architecture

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

Component diagram: [`diagrams/components.mmd`](docs/diagrams/components.mmd)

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

#### 3.1 Page structure
Every page has the same skeleton (semantic HTML, one `h1`):
`skip link → <header class="sidebar"> (identity, menu button, language switcher, <nav>, profile links) → <main id="main"> (page content in <section>s with h2) → <footer>`.

#### 3.2 Navigation
- Main navigation with 7 items on every page, current item marked with
  `aria-current="page"` (tested, T-08).
- Desktop ≥ 1024px: sticky left sidebar. Tablet 640–1023px: horizontal nav in
  the top header. Mobile < 640px: menu button (`aria-expanded`) opens the list;
  without JS the list is always visible.
- Every page links to the privacy statement from the footer; Home has cards for
  all sections; a skip link jumps to `<main>`.

#### 3.4 Storage
- **No database.** Content is static and small (~140 strings per language).
- Texts are PHP arrays in `lang/*.php` (`return [...]`), loaded once per request
  (English loaded additionally only if a key is missing);
  `tools/check_i18n.php` verifies identical keys in all languages.
- Visitor data: nothing is stored. The only state is the language cookie and a
  PHP session holding the CSRF token for the contact form.
- Source of truth for facts: `docs/content.md`; backup: git repository.

### 4. Design decisions and trade-offs

#### D-1. PHP templates + language arrays vs. static pages per folder vs. JS translation
| Option | Pros | Cons |
|---|---|---|
| **A. PHP templates + `lang/*.php` (chosen)** | One template per page → structure is identical in all languages (Task 5); text separated from markup; correct `<html lang>`, titles and meta per language rendered on the server; works without JS; no build step; PHP is available on InfinityFree | Needs PHP locally to run; small runtime cost per request; URLs use `?lang=` instead of `/kk/` paths |
| B. Static HTML copies in `/kk/`, `/ru/`, `/en/` | Fastest, works on any host, clean URLs | 3× duplicated markup → layouts drift apart; every change made three times; text mixed with HTML |
| C. One HTML page, JS swaps text from JSON | Single file, instant switching | Content invisible without JS and to search engines; `<html lang>` and metadata wrong on first load; accessibility tools may read the wrong language |

**Decision:** A — best maintainability (NFR-07) and correct language metadata
(NFR-09) at the cost of needing PHP.

#### D-2. Contact: links + validated form → mailto vs. a form that sends e-mail from the server
| Option | Pros | Cons |
|---|---|---|
| **A. Profile links + form that validates on the server and opens a mailto: draft (chosen)** | No visitor data stored or sent by the site (privacy, NFR-04); no SMTP password in the repository; works on free InfinityFree where `mail()` is disabled; still exercises server-side validation, CSRF and translated errors | The visitor needs an e-mail app; one extra click; owner gets no message if the visitor doesn't press "send" |
| B. Form sends e-mail via SMTP (e.g. PHPMailer + Gmail app password) | One-click experience | Requires storing an SMTP secret on the host; spam/abuse risk; extra dependency; free hosting restrictions |
| C. Third-party form service (Formspree etc.) | Easy | Visitor data goes to a third party; external requests break the "no third parties" rule and CSP |
| D. Only links, no form | Simplest | No form to test (assignment lists form tests and validation messages) |

**Decision:** A.

#### D-3. Self-hosted font vs. Google Fonts CDN
Self-hosting Inter (3 woff2 subsets, ~93 KB) avoids sending visitor IPs to a
third party and keeps CSP `default-src 'self'`; trade-off — fonts must be
updated manually.

#### D-4. One page per content area (7 pages) vs. fewer pages with anchors
The first design grouped Subjects/Projects/Plans as anchored sections on 5 pages.
After review against the brief ("Home, Education, Subjects, Activities, Projects,
Plans, Contact") it was changed to **7 pages**: each required area has its own URL,
title and meta description in three languages, which is easier to verify and to
link. Trade-off — some pages are short (Projects has no public projects yet,
Plans has two paragraphs), and the menu has 7 items, so on tablets it wraps to
two lines.

#### D-5. Visual redesign after owner feedback (v1 light/teal → v2 dark "Autumn shell")
| Option | Pros | Cons |
|---|---|---|
| Keep v1 (white, teal, text-first) | Already tested; highest contrast | Owner did not like it |
| **v2: dark app shell + masonry, autumn palette (chosen)** | Matches the owner's taste (Pinterest/Spotify-like, autumn colours); photos stand out on dark panels; same HTML, only CSS + 3 small markup hooks (`data-page`, masonry class, decorative cover tile) | Dark themes need careful contrast (all pairs re-measured, axe 0 violations); masonry columns read top-to-bottom per column |
| Copy Spotify/Pinterest colours directly | Instantly recognisable | Brand imitation; owner explicitly asked for different colours |

**Decision:** v2 — see `DESIGN.md` v2.0. Content, structure, URLs and texts unchanged.

### UML-диаграммы

#### Sitemap — `docs/diagrams/sitemap.mmd`

![Sitemap](docs/diagrams/sitemap.png)

```mermaid
%% Sitemap — every page has the language switcher (KK | RU | EN) and the same 7-item navigation.
flowchart TD
    LS{{"Language switcher on every page<br/>?lang=kk | ru | en → same page"}}

    HOME["Home<br/>/ (index.php)<br/>intro + cards"]
    EDU["Education<br/>/education.php"]
    SUBJ["Subjects<br/>/subjects.php"]
    ACT["Activities<br/>/activities.php"]
    PRJ["Projects<br/>/projects.php"]
    PLN["Plans<br/>/plans.php"]
    CON["Contact<br/>/contact.php"]
    NF["404<br/>/404.php"]

    HOME --> EDU & SUBJ & ACT & PRJ & PLN & CON

    EDU --> EDU1["KBTU, major, year"] & EDU2["Previous school"]
    SUBJ --> SUBJ1["5 subjects + descriptions"]
    ACT --> HOB["Hobbies #hobbies"] & ACH["Achievements #achievements"] & EXT["Extracurricular #extracurricular"]
    PRJ --> P1["Projects #projects"] & P2["Skills #skills"] & P3["GitHub link"]
    PLN --> S1["Study #study"] & S2["Career #career"]
    CON --> LNK["Links #links"] & FRM["Contact form #write"] & PRV["Privacy #privacy"]

    LS -.-> HOME & EDU & SUBJ & ACT & PRJ & PLN & CON & NF
```

#### Use case: language switching (sequence diagram) — `docs/diagrams/usecase.mmd`

![Use case: language switching (sequence diagram)](docs/diagrams/usecase.png)

```mermaid
%% Sequence: a visitor switches the language to Kazakh.
sequenceDiagram
    autonumber
    actor V as Visitor
    participant B as Browser
    participant P as index.php
    participant BS as inc/bootstrap.php
    participant I as inc/i18n.php
    participant L as lang/kk.php
    participant H as inc/header.php + footer.php

    V->>B: Clicks "ҚАЗ" in the language switcher
    B->>P: GET /?lang=kk (HTTPS)
    P->>BS: require bootstrap.php
    BS->>B: (headers) CSP, nosniff, Referrer-Policy
    BS->>I: require i18n.php → detect_lang()
    alt lang in whitelist [kk, ru, en]
        I->>B: Set-Cookie: lang=kk (1 year, HttpOnly, Secure, SameSite=Lax)
        I->>I: $LANG = "kk"
    else invalid or missing ?lang
        I->>I: use cookie → Accept-Language → default "kk"
    end
    I->>L: require lang/kk.php
    L-->>I: array of strings (same keys as ru/en)
    P->>H: render_header("home"), page body, render_footer()
    H->>I: t()/te() look-ups, page_url(page, lang)
    H-->>P: HTML with escaped text
    P-->>B: 200 OK, <html lang="kk">, hreflang links, switcher (ҚАЗ = aria-current)
    B-->>V: Same page shown in Kazakh
    Note over B,I: Next visit without ?lang → cookie "kk" is used
```

#### Component diagram — `docs/diagrams/components.mmd`

![Component diagram](docs/diagrams/components.png)

```mermaid
%% Component / class diagram of the PHP site (no framework, no database).
classDiagram
    direction LR

    class Pages {
        <<entry points>>
        index.php
        education.php
        subjects.php
        activities.php
        projects.php
        plans.php
        contact.php
        404.php
    }
    class Bootstrap {
        <<inc/bootstrap.php>>
        +SUPPORTED_LANGS = [kk, ru, en]
        +PAGES, SOCIAL_LINKS, OWNER_EMAIL
        +send security headers()
        +e(string) string
        +str_length(string) int
        +is_https() bool
    }
    class I18n {
        <<inc/i18n.php>>
        +$LANG
        +$STRINGS
        +detect_lang() string
        +t(key) string  «escaped, en fallback + error_log»
        +tl(key) array
        +t_raw(key) string
        +page_url(page, lang) string
        +absolute_url(path) string
    }
    class Header {
        <<inc/header.php>>
        +render_header(page)
        +language_switcher(page) string
        +picture(name, altKey, w, h) string
    }
    class Footer {
        <<inc/footer.php>>
        +render_footer()
    }
    class LangFiles {
        <<lang/*.php>>
        kk.php : array
        ru.php : array
        en.php : array
    }
    class ContactForm {
        <<contact.php logic>>
        +CSRF token (session)
        +honeypot
        +validate(name, email, message)
        +build mailto link
    }
    class Assets {
        <<assets/>>
        css/style.css, css/fonts.css
        js/main.js
        fonts/inter-var-*.woff2
        img/*.webp, *.jpg, favicon.svg
    }
    class Htaccess {
        <<.htaccess>>
        HTTPS redirect
        deny inc/ and lang/
        ErrorDocument 404
        security + cache headers
    }

    Pages ..> Bootstrap : require
    Bootstrap ..> I18n : require
    Bootstrap ..> Header : require
    Bootstrap ..> Footer : require
    I18n ..> LangFiles : loads one by $LANG
    Header ..> I18n : uses t(), page_url()
    Footer ..> I18n : uses t()
    Pages ..> ContactForm : contact.php only
    Header ..> Assets : links CSS, JS, fonts, images
    Htaccess ..> Pages : routes, protects
    Htaccess ..> Assets : caching
```


## 4. Реализация и AI-workflow (T4, T7)

### 4.1 Реализация

*Источник: `AGENTS.md` (структура, команды, соглашения); архитектура — раздел 3*

#### Repository structure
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

#### Commands
```bash
php -S localhost:8000 -t site          # run locally → http://localhost:8000
php -l site/index.php                  # syntax-check one file
php tests/check_i18n.php               # whitelist, escaping, en fallback
php tools/check_i18n.php [--markdown]  # missing/extra keys, strings same as English
python tools/build_report.py .          # assemble 01_Report.md from docs/ (REPORT_STUDENT_ID=... only for the PDF copy)
for f in $(find site -name '*.php'); do php -l "$f"; done   # check all PHP files
```
PHP 8.x must be installed locally (`winget install PHP.PHP.8.3` on Windows).

#### Conventions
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

### 4.2 AI-workflow

*Источник: `docs/ai-log.md`*

| Item | Value |
|---|---|
| Vibe-coding platform | Claude Code (VS Code extension), agent mode with file, shell and browser-automation tools |
| Model | Claude Opus 5.5 |
| Session | one working session, 06.12.2026, 17:04–19:45 (Asia/Almaty, GMT+5) |
| Owner / reviewer | Arsen Abilmazhin — wrote every prompt, supplied all facts, approved or rejected each result |
| Evidence | prompts below are quoted from the session transcript; **6 exchanges (E-04, E-07, E-08, E-10, E-11, E-13) are reproduced in full — exact prompt and complete response — in `docs/ai-transcript.md`** (student ID and patronymic redacted); the full raw transcript is kept locally because it contains private data; every result is a git commit in the public repository |
| Paid services | none (no paid AI subscription bought for this project, free hosting) |

#### 1. How the work was organised

1. **Context files first.** `DESIGN.md` (design system), `AGENTS.md` (rules for the agent:
   PHP 8 without framework/DB, all text in `site/lang/*.php`, escape output, no secrets,
   **no invented facts**, TODO for anything missing) and `docs/content.md` (owner facts,
   single source of truth) were created before any code.
2. **One prompt = one deliverable.** Each prompt asked for one task document or one change.
3. **The agent verifies its own output** before reporting: `php -l`, `php tools/check_i18n.php`,
   `php tests/check_i18n.php`, `node tests/e2e.cjs` (headless Edge + axe-core), screenshots.
4. **The owner decides.** Results were accepted, corrected or rejected by the owner; decisions
   are recorded in `docs/review.md`, `docs/i18n-review.md` and `docs/requirements.md` §10.
5. **Every step is committed** (one commit per change), so each AI change can be inspected and reverted.

#### 2. Exchanges

Prompts were written in Russian; short quotes are given in the original language.

| # | Owner prompt (quote / summary) | AI output | Verification | Owner decision |
|---|---|---|---|---|
| E-01 | «Выполни это задание, используй скилл awesome-design-md. Что от меня требуется?» + PDF of the brief | List of 12 facts and 3 photos the owner must supply; plan of deliverables | — | Accepted; owner answered all 12 questions |
| E-02 | Owner facts (bio, 3rd year, SITE, Information Systems, Gymnasium No. 15, subjects, hobby, 2023 grant, no extracurricular, no projects, Plata, contacts, photos) | `docs/content.md` with exactly these facts. The AI noticed the e-mail was typed as `abilmazinasren@` and **asked** instead of guessing | Owner confirmed `abilmazinarsen@gmail.com`, friends' permission for the grant photo | Accepted (`5b451b4`) |
| E-03 | «Возьми DESIGN.md из коллекции [vercel / linear / notion] и адаптируй… акцентный цвет [#0F766E]… шрифт [Inter / IBM Plex Sans / Manrope]… WCAG AA, :focus-visible, prefers-reduced-motion… создай AGENTS.md» | `DESIGN.md` v1 (from `notion`, brand removed, teal #0f766e, Inter with Kazakh glyphs), `AGENTS.md`, README credits. The AI chose the bracketed options itself and **reported** the choice | Contrast of every colour pair calculated | Accepted (`1909e22`); later **rejected by the owner** as too plain → E-14 |
| E-04 | Requirements prompt: audience, scope, risks, ≥ 8 FR, ≥ 6 measurable NFR (WCAG 2.1 AA), ≥ 6 user stories with Given/When/Then, MoSCoW backlog with story points in 2 iterations, «ничего не выдумывай» | `docs/requirements.md`: FR-01…12, NFR-01…09, US-01…08, AC-01…14, backlog B-01…15 (19 + 21 SP) | Checked against the brief | Accepted (`5b451b4`) |
| E-05 | «…составь docs/privacy.md: content inventory… ассеты… public / private / omitted… риски (2FA, уникальные пароли)… способ связи без телефона» | Inventory, asset register with licences, classification (patronymic omitted, phone/address/grades omitted, friends' photo "permission needed → given"), risks E-01…E-09 | Owner answered: own photos, permission from friends, Kazakh spelling of surname | Accepted (`c10eaaf`, `8463265`) |
| E-06 | «…составь docs/design.md и диаграммы: sitemap… wireframes 1280/375… usecase.mmd… components.mmd… решения: PHP vs static vs JS, mailto vs server form…» | `docs/design.md`, 3 Mermaid diagrams rendered to SVG/PNG, decisions D-1…D-4 | Diagrams rendered with Mermaid in a headless browser to check syntax | Accepted (`a8024a4`, `8dbdb6a`) |
| E-07 | «Сгенерируй первую версию сайта… 7 страниц… i18n.php: ?lang по белому списку → cookie → Accept-Language → kk… t() с htmlspecialchars… форма… .htaccess…» | 7 pages, `inc/` partials, `lang/{kk,ru,en}.php` (154 keys), contact form (CSRF, honeypot, server validation, mailto), CSS/JS, optimised photos | `php -l`, e2e 19/19, axe 0 violations, screenshots at 360/768/1366 px | Accepted (`0ad904f`) — but contained a hidden defect, see §3 (1) |
| E-08 | «Сравни kk.php, ru.php и en.php… tools/check_i18n.php… таблица ключ \| KK \| RU \| EN \| замечание, отметь, где не уверен» | Checker script; full table in `docs/i18n-review.md`; 12 Kazakh rows marked ⚠ CHECK | Script output: 0 missing / 0 extra | **Corrected by owner**: owner reviewed the 12 rows and confirmed them; sign-off recorded (`67f8575`, `d97cc94`) |
| E-09 | «Проверь весь репозиторий как ревьюер перед релизом… утверждения обо мне, которых нет в content.md… секреты… повторяющийся код» | `docs/prerelease-review.md`: 9 AI-written claims removed (e.g. "future projects will be on GitHub"), dead CSS removed, helpers extracted | Re-ran all checks | Accepted (`f3a7c7e`) |
| E-10 | Test plan prompt (≥ 14 TC, traceability AC → US → FR/NFR → TC, defect log) | `docs/tests.md`: TC-01…23, full traceability, defect log DEF-01…07 | Every AC covered by ≥ 1 TC | Accepted (`05fc3c1`) |
| E-11 | «Отрефактори i18n.php и header.php без изменения поведения… lang_url($lang)…» + «Ты — строгий ревьюер кода… R-01… Ничего не исправляй сам» | Refactor + **agentic review** `docs/review.md` with 17 findings | Refactor: HTML of 48 responses identical before/after. Review found a fatal error that all tests had missed | See §4 |
| E-12 | «Собери… единый Markdown-отчёт 01_Report.md… ничего не добавляй от себя… [НЕ ЗАПОЛНЕНО]» | `tools/build_report.py` + `01_Report.md`; empty sections marked | Script checked that every source line appears in the report | Accepted (`b502aeb`) |
| E-13 | Owner: fix R-01, R-02; R-04 "own way"; reject R-14; repo URL; site URL | Fixes; before pushing, the AI found the **patronymic** in public docs and the student ID in the report and kept both out of the public repository (history rewritten before the first push) | e2e T-20 FAIL before the fix, 20/20 after; history scan for personal data = 0 | Accepted (`066be69`, `a8492fd`, `d97cc94`) |
| E-14 | «Проверь… дизайн мне вообще не зашел… как у Pinterest или Spotify… цвета не совпадали с оригинальными… осень: коричневый, оранжевый, тёмно-зелёные, серые, белый, тёмные» | `DESIGN.md` v2 "Autumn shell": dark app shell + masonry cards; layout ideas from the `spotify` and `pinterest` entries, brand colours/fonts not used | Contrast of all pairs ≥ 4.5 : 1, axe 0 violations, e2e 20/20, screenshots | Accepted (`23bc3b3`) |
| E-15 | «я не заметил изменений на сайте… также улучши текст на сайте. Добавь воды» | Diagnosis: new CSS was on the server, the browser kept the old one (7-day cache) → versioned asset URLs. 25 strings expanded in 3 languages without new facts; the AI listed the 5 sentences that express opinions on the owner's behalf | Live check of the deployed CSS; i18n parity OK; e2e 20/20 | Accepted; owner confirmed the opinions ("все окей") (`4f416be`, `7b29a24`) |

#### 3. Where the AI was wrong and how it was caught

| # | Problem caused by the AI | How it was found | Fix |
|---|---|---|---|
| 1 | Typo `date_creat()` in `inc/footer.php` (E-07): every page ended in a PHP fatal error, the footer and privacy link were missing | Not by the tests (19/19 PASS — browsers silently repair truncated HTML). Found by the **agentic review** (R-01) | Typo fixed; new test T-20 checks the raw HTML; defect DEF-08/09 |
| 2 | Texts with claims the owner never made ("from basic syntax to working programs", "future projects will be on GitHub") | Pre-release review against `content.md` (E-09) | 9 sentences rewritten to the owner's words |
| 3 | The owner's patronymic was copied into `docs/content.md` / `docs/privacy.md`, which would become public on GitHub | Agent's own privacy scan before the first push | Removed from all commits before pushing |
| 4 | A full e2e run against the free hosting (~200 requests) triggered HTTP 502 for a few minutes | Observed during the deployed check | Rule added to `docs/tests.md`: never run e2e against the host |
| 5 | `.htaccess` caching (7 days) hid the redesign from the owner | Owner: "I did not notice any changes" | Asset URLs now carry `?v=<file time>` |
| 6 | Instructions "upload the contents of `site/`" were not enough: only top-level files reached the server → HTTP 500 | Agent probed the host (CSS 404, PHP 500) | ZIP package + step-by-step upload instructions |

#### 4. Agentic review — accepted / corrected / rejected

Full report: `docs/review.md` (17 findings R-01…R-17).

| Decision | Finding | Result |
|---|---|---|
| Accepted | R-01 fatal error in footer | Fixed, regression test T-20 |
| Accepted | R-02 tests could not detect PHP errors | T-20 + raw-HTML check in T-17 |
| Accepted | R-03 PHP errors shown to visitors | `display_errors=0`, errors only in the log |
| Corrected | R-04 add HSTS | Owner changed it: enable only **after** HTTPS was verified on the host, only on HTTPS responses, no `preload` |
| Rejected | R-14 replace globals by a class | Globals are justified for a site of this size |
| Accepted (2nd round) | R-05, R-06, R-07, R-17 | Documentation corrected / evidence added |
| Deferred — low priority | R-08…R-13, R-15, R-16 | No change to the released site; see `docs/review.md` §4 |

#### 5. Evaluation

- **Speed:** requirements → deployed, tested trilingual site with all documents in one afternoon.
- **Quality gates mattered more than generation:** the only serious defect passed the AI's own
  test suite and was caught by a second, adversarial AI pass (review) — tests were then
  improved so the same class of error is now detected.
- **Truthfulness needs a written rule:** `AGENTS.md` "no invented facts" + `content.md` +
  a review pass kept the texts honest; when the owner asked for longer texts, the AI listed
  the opinion sentences it had added so the owner could confirm them.
- **Privacy needs a check before publishing:** the agent stopped a push that would have
  exposed the patronymic and the student ID.
- **The owner stays in charge:** the owner rejected the first design, changed one review
  finding, rejected another and confirmed every Kazakh text.


## 5. Мультиязычность (T5)

*Источник: `docs/design.md` §3.3*

### 3.3 Language switching
Sequence diagram: [`diagrams/usecase.mmd`](docs/diagrams/usecase.mmd)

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


## 6. Тестирование и трассируемость (T6)

*Источник: `docs/tests.md`*

Source of requirements: [`requirements.md`](docs/requirements.md) (FR-01…FR-12, NFR-01…NFR-09,
US-01…US-08, AC-01…AC-14).

**Environments**
- **L** — local: `php -S localhost:8000 -t site` (PHP 8.3), Windows 11.
- **D** — deployed: `https://arsenabilmazhin.freedev.app` (InfinityFree).

**Automated checks** (run before every release, results in `docs/test-results/`):
- `node tests/e2e.cjs` — browser tests T-01…T-20 (Edge/Chromium + axe-core);
- `php tests/check_i18n.php` — language whitelist, escaping, English fallback;
- `php tools/check_i18n.php` — missing / extra / untranslated keys.

**Do not run `tests/e2e.cjs` against the deployed site.** It sends ~200 requests in a
few minutes; on 06.12.2026 this made InfinityFree answer HTTP 502 (free-plan resource
limit) until the limit reset. Deployed checks (environment **D**) are done manually
(TC-14, TC-15, TC-20…TC-23) or with single page loads.

The columns **Actual result**, **Pass/Fail** and **Evidence** are filled in by the
owner during manual testing (screenshots → `docs/screenshots/`).

---

### 1. Test cases

#### TC-01 — Home page: introduction and language selector
- **Req:** AC-01 · US-01 · FR-01, FR-02
- **Env:** L, D
- **Steps:** 1) Open `/` in a fresh private window. 2) Look at the first screen.
- **Expected:** Name, photo, `h1` greeting, 2 introduction paragraphs, "Get in touch" button and cards for all 6 sections are visible; the language selector ҚАЗ · РУС · ENG is visible without opening any menu (desktop and mobile).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Home loads in kk/ru/en with name, photo, intro, "Get in touch" button and 6 section cards; selector ҚАЗ · РУС · ENG visible on desktop and mobile. Automated: T-01 (HTTP 200), T-02 (`<html lang>`, no untranslated keys), T-04 (photo loads). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-01, T-02, T-04 | `screenshots/deployed-desktop-home-kk.png`, `local-mobile-home-kk.png` |

#### TC-02 — Navigation on every page
- **Req:** AC-01 · US-01 · FR-12, NFR-02
- **Env:** L, D
- **Steps:** 1) On each of the 7 pages click every item of the main menu. 2) Check which item is highlighted. 3) Count clicks from any page to any section.
- **Expected:** 7 menu items on every page; every link opens the right page (HTTP 200); exactly one item is highlighted and has `aria-current="page"`; any section is reachable in ≤ 2 clicks.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| 7 menu links work on every page, exactly one `aria-current="page"`. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-08 | e2e output |

#### TC-03 — Switching between three languages from every page
- **Req:** AC-02 · US-02 · FR-02, NFR-09
- **Env:** L, D
- **Steps:** For each of the 7 pages: 1) open it in RU; 2) click ҚАЗ; 3) click ENG; 4) click РУС.
- **Expected:** After every click the **same page** opens in the selected language; all text (menu, headings, buttons, footer, `<title>`) is in that language; `<html lang>` = `kk` / `ru` / `en`; the active language is highlighted. 21 page × language combinations without untranslated text.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Language switch keeps the same page (RU→KK on Education); all 21 page × language combinations have the right `<html lang>` and no untranslated keys; deployed site 21/21. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-02, T-06 | e2e output; deployed probe 06.12.2026 |

#### TC-04 — Chosen language is remembered
- **Req:** AC-03 · US-02 · FR-03
- **Env:** L, D
- **Steps:** 1) Open `/?lang=en`. 2) Open `/plans.php` by typing the URL **without** `?lang`. 3) Close the tab, open `/` again.
- **Expected:** Steps 2 and 3 show English (cookie `lang=en`, 1 year, HttpOnly, SameSite=Lax).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Page opened without `?lang` is shown in the remembered language. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-07 | e2e output |

#### TC-05 — Education and Subjects content
- **Req:** AC-04, AC-05 · US-03 · FR-04, FR-05
- **Env:** L, D
- **Steps:** 1) Open Education in each language. 2) Open Subjects in each language. 3) Compare with `docs/content.md`.
- **Expected:** KBTU, School of IT and Engineering, Information Systems, 3rd year, 2024 — present, Gymnasium No. 15 Almaty 2011—2024 are shown; 5 subjects each have a one-sentence description; no fact that is not in `content.md`.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Education and Subjects content compared with `content.md` in the pre-release review (E-09) and confirmed by the owner (06.12.2026); pages load in 3 languages (T-01, T-02). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-01, T-02 + review | `docs/prerelease-review.md`; `screenshots/deployed-mobile-education-ru.png` |

#### TC-06 — Activities, Projects and Plans content
- **Req:** AC-06, AC-07 · US-04, US-05 · FR-06, FR-07
- **Env:** L, D
- **Steps:** 1) Open Hobbies & achievements, Projects, Plans in each language.
- **Expected:** Cooking/baking text + photo, grant 2023 text + photo with caption, extracurricular statement; skills with source course; GitHub link opens `github.com/Xazaart` in a new tab; Plata backend-developer goal shown.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Activities, Projects, Plans content compared with `content.md` (pre-release review, owner confirmation 06.12.2026); both photos load (T-04); GitHub link `https://github.com/Xazaart` has `target="_blank"` (rendered HTML). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-02, T-04 + review | `screenshots/deployed-desktop-activities-en.png` |

#### TC-07 — Links (internal, external, contact)
- **Req:** AC-08 · US-06 · FR-08, NFR-02
- **Env:** L, D
- **Steps:** 1) On Contact click e-mail, Telegram, Instagram, GitHub. 2) Click the profile links in the sidebar. 3) Click the Home cards and the "Privacy" link in the footer. 4) Run a link checker (e.g. W3C Link Checker) on the deployed site.
- **Expected:** `mailto:abilmazinarsen@gmail.com` opens the mail app; Telegram → `t.me/Xazzart`, Instagram → `instagram.com/xazaart`, GitHub → `github.com/Xazaart`, external links open in a new tab; no broken links.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Link targets checked in the rendered Contact page (agent, 06.12.2026): `mailto:abilmazinarsen@gmail.com`, `https://t.me/Xazzart`, `https://www.instagram.com/xazaart/`, `https://github.com/Xazaart`, external links `target="_blank" rel="noopener noreferrer"`; internal links T-08; no 4xx/5xx on the deployed site (TC-22). External sites themselves were not opened by the agent. | PASS — T-08 + HTML check | agent check 06.12.2026 |

#### TC-08 — Responsive layout at 375 / 768 / 1280 px
- **Req:** AC-11 · US-07 · NFR-01
- **Env:** L, D (DevTools device toolbar + real phone)
- **Steps:** 1) Open each page at 375 px, 768 px and 1280 px width. 2) Scroll to the bottom. 3) Rotate the phone.
- **Expected:** No horizontal scrolling; 375 px — top bar with menu button, switcher visible, cards 1 per row; 768 px — horizontal menu, cards 2 per row; 1280 px — sticky left sidebar, content ≤ 720 px; images scale, text readable without zoom.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| No horizontal scroll at 360 / 768 / 1366 px on all 21 page/language combinations (T-03); layouts checked on screenshots; owner: "on the phone everything works". e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-03 | `screenshots/local-mobile-*.png`, `local-tablet-*.png`, `local-desktop-*.png` |

#### TC-09 — Mobile menu
- **Req:** AC-11 · US-07 · NFR-01, NFR-03
- **Env:** L, D (375 px)
- **Steps:** 1) Tap "Menu". 2) Tap a menu item. 3) Open the menu again and press Esc (keyboard) / tap "Menu" again.
- **Expected:** The menu opens and closes; `aria-expanded` switches `true`/`false`; Esc closes it and focus returns to the button; with JavaScript disabled the menu is always visible.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Menu opens/closes, `aria-expanded` true/false, Escape closes. JS-disabled behaviour not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-09 | `screenshots/local-mobile-menu-open-ru.png` |

#### TC-10 — Contact form: empty fields (three languages)
- **Req:** AC-09 · US-06 · FR-09, NFR-03
- **Env:** L, D
- **Steps:** For KK, RU and EN: 1) open Contact; 2) press the submit button without filling anything; 3) repeat with JavaScript disabled.
- **Expected:** Errors appear under each field in the **current language** (KK «Атыңызды енгізіңіз.», RU «Введите ваше имя.», EN «Please enter your name.»); fields get a red border and `aria-invalid="true"`; focus moves to the first invalid field; without JS the server shows the same messages plus an error summary.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Empty form: Kazakh error, `aria-invalid="true"`, focus on first field with JS (T-12); without JS the server shows the errors in Russian (T-13). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-12, T-13 | `screenshots/local-form-errors-ru.png` |

#### TC-11 — Contact form: invalid e-mail and length limits
- **Req:** AC-09 · US-06 · FR-09, NFR-05
- **Env:** L, D
- **Steps:** 1) Name `A`, e-mail `not-an-email`, message `short`. 2) Submit with JS on, then with JS off. 3) Name of 81 characters.
- **Expected:** Messages: name 2–80 characters, valid e-mail (example name@example.com), message 10–2000 characters — in the current language; entered values are kept after the server round-trip.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Invalid e-mail and too-short message give the translated messages, input kept after the server round-trip (T-13). The 81-character name case is not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-13 | e2e output |

#### TC-12 — Contact form: valid submission and honeypot
- **Req:** AC-10 · US-06 · FR-09, NFR-04, NFR-05
- **Env:** L, D
- **Steps:** 1) Fill valid name, e-mail, message → submit. 2) Click "Open e-mail draft". 3) In DevTools make the hidden field `website` visible, fill it, submit valid data. 4) Send a POST without the `csrf` field (e.g. `curl -d "name=Bot&email=b@example.com&message=hello world"`).
- **Expected:** 1–2) Success message; the mail app opens with recipient, subject and message prefilled; nothing is stored on the server (no files/DB). 3) Honeypot: the page shows success but the link contains no message. 4) Response contains "The form has expired" — no success.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Valid submission shows success and a `mailto:` draft to the owner (T-15); POST without CSRF token rejected (T-16); nothing is stored (no DB/file writes in the code). Honeypot case not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-15, T-16 | e2e output |

#### TC-13 — Keyboard navigation and visible focus
- **Req:** AC-12 · US-07 · NFR-03
- **Env:** L, D
- **Steps:** 1) Load Home, press Tab. 2) Press Enter on "Skip to content". 3) Tab through the whole page, the language switcher and the form; submit the form with Enter.
- **Expected:** First Tab shows "Skip to content"; Enter moves focus to `<main>`; every link/button/field shows a clearly visible orange focus outline (teal in design v1); order is logical; no keyboard trap; touch targets ≥ 44 × 44 px.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| First Tab focuses visible "Skip to content" (T-10); focused links show a 3 px solid orange outline (T-11); no keyboard trap observed. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-10, T-11 | e2e output |

#### TC-14 — Alt text, contrast, Lighthouse Accessibility ≥ 90
- **Req:** AC-12 · US-07 · NFR-03
- **Env:** D (Chrome DevTools → Lighthouse, mode "Navigation", Mobile and Desktop)
- **Steps:** 1) Run Lighthouse (Accessibility, Performance, Best Practices, SEO) on Home, Activities and Contact. 2) Inspect every `<img>` for `alt`. 3) Check text contrast with DevTools colour picker or WebAIM Contrast Checker.
- **Expected:** Accessibility ≥ 90 on all three pages; all images have meaningful translated `alt`; text contrast ≥ 4.5 : 1 (body 12.3 : 1, links 5.5 : 1 per DESIGN.md).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| PageSpeed Insights / Lighthouse on the deployed Home page (EN), 06.12.2026 19:36 GMT+5. **Desktop:** Performance 100, Accessibility 100, Best Practices 100, SEO 100 (FCP 0.3 s, LCP 0.5 s, TBT 0 ms, CLS 0). **Mobile:** Performance 96, Accessibility 100, Best Practices 100, SEO 100 (FCP 1.2 s, LCP 2.4 s, CLS 0). Alt texts present on all images (e2e T-02); all colour pairs ≥ 4.5 : 1 (DESIGN.md v2). Activities and Contact pages not measured with Lighthouse separately (axe-core 0 violations on all pages, T-05). | Pass (Home) | `docs/screenshots/deployed-lighthouse-desktop-scores.png`, `deployed-lighthouse-desktop-details.png`, `deployed-lighthouse-mobile-scores.png`, `deployed-lighthouse-mobile-details.png` |

#### TC-15 — Browser compatibility
- **Req:** US-07 · NFR-08
- **Env:** D — Chrome (desktop), Firefox (desktop), Safari on iPhone **or** Chrome on Android
- **Steps:** In each browser open Home, Activities, Contact; switch language; open the mobile menu (phone); submit an empty form.
- **Expected:** Same layout and behaviour in all browsers; fonts (Inter) load; images (WebP or JPEG fallback) show; form messages work.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Desktop Microsoft Edge (Chromium): agent, all pages, 06.12.2026 (e2e 20/20 locally, deployed probe 21/21). Phone: owner, 06.12.2026 — "on the phone everything works" (browser not recorded). Firefox (desktop): owner, 06.12.2026 — works. | Pass | Owner's message 06.12.2026; agent probe log |

#### TC-16 — Error handling: 404 page
- **Req:** AC-14 · US-08 · FR-11
- **Env:** L (`/404.php`), D (any unknown URL)
- **Steps:** 1) Open `/does-not-exist` and `/abc/def.php`. 2) Switch language on the 404 page. 3) Open `/inc/bootstrap.php` and `/lang/kk.php`.
- **Expected:** HTTP 404 with the styled, translated "Page not found" page and a link home (also from nested paths — CSS/images load); internal folders return 404, no PHP source or text arrays are shown.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| 404 status with translated text and complete HTML; `inc/` and `lang/` return 404 (T-17); same on the deployed site (agent probe). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-17 | e2e output; deployed probe 06.12.2026 |

#### TC-17 — Error handling: invalid `?lang=` values
- **Req:** AC-02 · US-02 · NFR-05
- **Env:** L, D
- **Steps:** Open `/?lang=xx`, `/?lang=../../etc/passwd`, `/education.php?lang=<script>alert(1)</script>`, `/?lang[]=kk`.
- **Expected:** No error, no warning, no file disclosure; the value is ignored and the page is shown in the cookie / browser / default language; nothing from the parameter appears unescaped in the HTML.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| `?lang=xx`, `?lang=../../etc/passwd`, `?lang[]=kk` → HTTP 200, default `<html lang="kk">`, no PHP warning, no file content; `?lang=<script>…` → nothing unescaped in the HTML (agent check, local, 06.12.2026; `../../etc/passwd` also on the deployed site). | PASS — agent check | agent check 06.12.2026 |

#### TC-18 — Privacy statement
- **Req:** AC-13 · US-08 · FR-10, NFR-04
- **Env:** L, D
- **Steps:** On every page click "Privacy" in the footer, in all three languages.
- **Expected:** Contact page opens at `#privacy`; 5 statements in the current language (no trackers, technical cookies only, form stores nothing, hosting logs, no phone/address/grades).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Footer privacy link in the current language on every page (T-20); privacy statement on Contact. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-20 | e2e output |

#### TC-19 — Security: escaping and headers
- **Req:** US-08 · NFR-05
- **Env:** L, D
- **Steps:** 1) Submit `<script>alert(1)</script>` as name and `"><img src=x onerror=alert(1)>` as message with an invalid e-mail. 2) DevTools → Network → response headers of `/`.
- **Expected:** 1) No alert; the text is shown literally inside the field. 2) `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `X-Frame-Options: DENY` present.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| XSS payloads rendered as text (T-14); CSP, nosniff, Referrer-Policy present (T-18); `X-Frame-Options` present on the deployed site (agent probe). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-14, T-18 | e2e output; deployed probe 06.12.2026 |

#### TC-20 — Deployed site: HTTPS and redirect from HTTP
- **Req:** AC-14 · US-08 · NFR-05
- **Env:** D
- **Steps:** 1) Open `http://<subdomain>/` and `http://<subdomain>/contact.php?lang=kk`. 2) Click the padlock → certificate.
- **Expected:** Both redirect (301) to the `https://` URL with the same path and query; valid certificate, no mixed-content warnings in the console.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Owner, 06.12.2026: `http://arsenabilmazhin.freedev.app/` redirects to `https://…`. Agent check (headless Edge): `http://…/contact.php?lang=kk` → `https://…/contact.php?lang=kk`, valid certificate, `Strict-Transport-Security: max-age=31536000` present. | Pass | Owner observation; agent probe log 06.12.2026 |

#### TC-21 — Deployed site: Cyrillic and Kazakh letters
- **Req:** AC-02 · US-02 · NFR-09
- **Env:** D
- **Steps:** 1) Open the KK version of every page. 2) Find the letters ә ғ қ ң ө ұ ү һ і (e.g. «Арсен Әбілмәжін», «Қызығушылық», «Ақпараттық жүйелер»). 3) View page source → `<meta charset>`; Network → `Content-Type`.
- **Expected:** All letters render in the Inter font (no boxes "□" or question marks); `charset=UTF-8` in header and meta; RU text renders correctly.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Agent check (headless Edge), 06.12.2026: all 7 pages in KK return 200, `<html lang="kk">`, Kazakh letters ә ғ қ ң ө ұ ү һ і present in the page text; no font or resource errors (TC-22). Owner's phone, 06.12.2026: "on the phone everything works". | Pass | agent probe log 06.12.2026 |

#### TC-22 — Deployed site: all resources load (no 404)
- **Req:** NFR-06 · Definition of Done
- **Env:** D
- **Steps:** DevTools → Network (Disable cache) → reload every page; filter by status 4xx/5xx; check the Console.
- **Expected:** All CSS, JS, fonts, images, favicon return 200/304; no console errors; each page ≤ 1 MB transferred.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Agent check (headless Edge), 06.12.2026: 21 page/language loads on the deployed site, **0 responses with status 4xx/5xx** (CSS, JS, fonts, images, favicon all loaded); footer privacy link and new design present on every page. | Pass (agent) | agent probe log 06.12.2026 |

#### TC-23 — Manual user test with another person
- **Req:** all US · Task 6 ("at least one other person")
- **Env:** D, tester's own phone
- **Steps:** Give the URL only. Tasks: 1) find where Arsen studied before KBTU; 2) switch the site to Kazakh; 3) find his GitHub; 4) send him a message via the form. Observe silently, note problems.
- **Expected:** All 4 tasks completed without help; problems noted in the defect log.

| Tester (initials) | Date | Actual result | Pass/Fail | Evidence |
|---|---|---|---|---|
| ААБ | 06.12.2026 | Tester used the deployed site and reported that everything works well. | Pass | Tester's message to the owner (06.12.2026) |

---

### 2. Traceability (AC → US → FR/NFR → TC → result)

"Automated result" = output of `tests/e2e.cjs` / `tests/check_i18n.php` on **L**, 06.12.2026
(see `docs/test-results/e2e-results-local.json`). "Manual result" — filled in by the owner.

| AC | US | FR / NFR | Test cases | Automated result (L) | Manual result (L/D) |
|---|---|---|---|---|---|
| AC-01 | US-01 | FR-01, FR-12, NFR-02 | TC-01, TC-02 | PASS — T-01, T-08 | D: tester ААБ — works well (TC-23) |
| AC-02 | US-02 | FR-02, NFR-09 | TC-03, TC-17, TC-21 | PASS — T-02, T-06; check_i18n 6/6 | |
| AC-03 | US-02 | FR-03 | TC-04 | PASS — T-07 | |
| AC-04 | US-03 | FR-04 | TC-05 | PASS — T-01/T-02 (page renders, no missing keys); content — manual | |
| AC-05 | US-03 | FR-05 | TC-05 | PASS — T-01/T-02; content — manual | |
| AC-06 | US-04 | FR-06 | TC-06 | PASS — T-04 (photos load) | |
| AC-07 | US-05 | FR-07 | TC-06, TC-07 | PASS — T-01, T-08 | |
| AC-08 | US-06 | FR-08 | TC-07 | — (external sites: manual) | |
| AC-09 | US-06 | FR-09, NFR-03 | TC-10, TC-11 | PASS — T-12 (JS, kk), T-13 (server, ru) | |
| AC-10 | US-06 | FR-09, NFR-04, NFR-05 | TC-12, TC-19 | PASS — T-15, T-16, T-14 | |
| AC-11 | US-07 | NFR-01 | TC-08, TC-09 | PASS — T-03 (360/768/1366), T-09 | |
| AC-12 | US-07 | NFR-03 | TC-13, TC-14 | PASS — T-10, T-11, T-05 (axe 0 violations) | D: Lighthouse Accessibility 100 (desktop + mobile, TC-14) |
| AC-13 | US-08 | FR-10, NFR-04 | TC-18 | PASS — T-20 (footer privacy link, kk/ru/en, all pages; after fix `066be69`) | |
| AC-14 | US-08 | FR-11, NFR-05 | TC-16, TC-20 | PASS — T-17 (404, internals), T-18 (headers); HTTPS redirect — D only | D: http → https redirect PASS (TC-20); 404 PASS (agent probe) |

Coverage of the remaining requirements:

| Requirement | Test cases |
|---|---|
| NFR-06 Performance | TC-14 (Lighthouse), TC-22; automated T-19 (largest page /activities.php = 226 KB, limit 1 MB; 06.12.2026) |
| NFR-07 Maintainability | `tools/check_i18n.php` (identical keys), code review `docs/prerelease-review.md` |
| NFR-08 Compatibility | TC-15 |
| — Manual user test | TC-23 |

**All 14 acceptance criteria are covered by at least one test case.**

---

### 3. Defect log

Severity: **Critical** (site/feature unusable, security) · **Major** (requirement not met) ·
**Minor** (cosmetic / small deviation).

Defects already found and fixed during development:

| ID | Description | Severity | Found in | Fix (commit) | Re-test |
|---|---|---|---|---|---|
| DEF-01 | Mobile header (name + menu + language switcher) wider than 390 px → horizontal scroll | Major | TC-08 (screenshot review) | Switcher moved to a second row on mobile; grid `minmax(0,1fr)` — `3e928b4` | PASS — T-03 |
| DEF-02 | axe-core `label-content-name-mismatch`: menu button `aria-label` «Мәзірді ашу» differs from visible text «Мәзір» | Minor | TC-14 (axe) | `aria-label` removed, visible label used — `3e928b4` | PASS — T-05 |
| DEF-03 | Grant photo 236 KB > NFR-06 limit of 200 KB per image | Minor | TC-22 | Re-encoded to 193 KB — `3e928b4` | PASS — T-19 |
| DEF-04 | `includes/` and `lang/` returned HTTP 200 on the local server (no `.htaccess`) | Major | TC-16 | PHP guard → 404 in every internal file — `f45b0a2` | PASS — T-17 |
| DEF-05 | After renaming to `activities.php`, photo `alt` pointed to old keys → alt showed `[interests.hobby_alt]` | Major | TC-14 / T-02 extended | Keys fixed; test now also checks alt/title/meta — `0ad904f` | PASS — T-02 |
| DEF-06 | Same section named differently in menu and page title (Хобби и достижения vs Интересы) | Minor | TC-03 | Terminology unified — `67f8575` | PASS — tools/check_i18n |
| DEF-07 | Texts contained claims not in content.md (e.g. "future projects will be on GitHub") | Major | TC-05, TC-06 | Shortened to owner's facts — `f3a7c7e` | PASS — manual review |

Template for new defects:

| ID | Description | Severity | Found in TC | Fix (commit) | Re-test (date, result) |
|---|---|---|---|---|---|
| DEF-08 | Fatal error in the footer (`date_creat()` typo) on every page: footer and privacy link missing, HTML not closed, PHP error with server path shown | Critical | TC-18 (agentic review R-01) | `date_create()` — `066be69` | PASS — T-20, 06.12.2026 |
| DEF-09 | e2e suite reported 19/19 PASS while every page had DEF-08 (no check for PHP errors / footer) | Major | Agentic review R-02 | T-20 + raw-HTML check in T-17 — `066be69` | PASS — T-20 FAIL before fix, PASS after, 06.12.2026 |


## 7. Агентное ревью (T7)

*Источник: `docs/review.md`*

**Reviewer:** AI agent (Claude Code, Claude Opus 5.5), role "strict code reviewer".
**Scope:** the whole repository at commit `86912b8`, checked against `docs/requirements.md`.
**Rule:** report only, no fixes. The owner decides what happens to each finding (last column).
**Method:** read every PHP/JS/CSS/.htaccess file; ran the local server
(`php -S localhost:8000 -t site`), `curl` on all pages, `php tests/check_i18n.php`,
`php tools/check_i18n.php`, `node tests/e2e.cjs` (19/19 PASS, see R-02 for why that is misleading).

Severity: **high** = requirement broken or security impact · **medium** = partial compliance or
a real risk on the host · **low** = quality / hygiene.

### 1. Findings

| ID | Axis | Sev. | File : line | Evidence | Proposed fix | Owner decision |
|---|---|---|---|---|---|---|
| R-01 | Requirements | **high** | `site/inc/footer.php:11` | `date_creat(LAST_UPDATED)` is a typo of `date_create`. Every page ends with `Fatal error: Uncaught Error: Call to undefined function date_creat()` (seen with `curl -s "http://localhost:8000/?lang=en" \| tail`). The footer, its "Privacy" link and `</main></body></html>` are never output. Introduced in commit `0ad904f`. Breaks **AC-13 / FR-10** (privacy link in footer) and leaves invalid HTML on every page. | Change to `date_create(...)`, or drop the variable and use `substr(LAST_UPDATED, 0, 4)`. | **Accepted** — fixed in `066be69` (`date_create`); regression test T-20 |
| R-02 | Maintainability (tests) | **high** | `tests/e2e.cjs:72` | The e2e suite passed 19/19 while every page had a fatal error. It checks only `[key]` placeholders, `lang`, overflow, images and axe. It never checks for PHP errors or for the footer. `docs/prerelease-review.md:71` and `docs/tests.md` (traceability) report these results as evidence. | Add a check to T-01/T-02 that the body contains no `Fatal error`/`Warning:`/`Notice:` and that `footer.site-footer a[href*="#privacy"]` exists. Add a test for AC-13. Re-run and update the reported results. | **Accepted** — new T-20 (raw HTML complete, no PHP errors, footer privacy link per language) and T-17 checks 404 HTML; FAIL before the fix, 20/20 PASS after (`066be69`) |
| R-03 | Security | **medium** | `site/inc/bootstrap.php:6` (whole `site/`) | No `ini_set('display_errors', '0')` / `error_reporting` anywhere. R-01 shows the result: the error is printed to visitors with the absolute server path (`C:\Users\…\site\inc\footer.php`). On InfinityFree the setting depends on the account's PHP config, so the code does not guarantee NFR-05 "no disclosure". | At the top of `bootstrap.php`: `ini_set('display_errors', '0'); ini_set('log_errors', '1');`. Optionally also `php_flag display_errors off` in `.htaccess`. | **Accepted** — `display_errors=0`, `display_startup_errors=0`, `log_errors=1` set at the top of `bootstrap.php` (no `.htaccess` `php_flag`: not supported on every free host); verified: warnings go to the log even when the server has `display_errors=1` |
| R-04 | Security | **medium** | `site/inc/bootstrap.php:40-45`, `site/.htaccess:22` | No `Strict-Transport-Security` header. The HTTPS redirect (`.htaccess:12`) does not stop SSL stripping on the first visit. NFR-05 asks for "HTTPS only". | After HTTPS works on the deployed site, send `Strict-Transport-Security: max-age=31536000` only when `is_https()`. Do not add `preload` on a shared free subdomain. | **Corrected** — HSTS enabled only after HTTPS was verified on the deployed host (06.12.2026: valid certificate, http → https); sent only when `is_https()`, `max-age=31536000`, no `includeSubDomains`/`preload` (shared free domain) — `066be69` |
| R-05 | Requirements (docs) | **medium** | `docs/requirements.md:53-54, 87-90` | FR-05, FR-06, FR-07, AC-05, AC-06 and AC-07 still name the old pages "Education page lists subjects", "Interests page", "Skills & plans page". The site has 7 pages (Subjects, Activities, Projects, Plans). The traceability in `docs/tests.md` therefore points to pages that no longer exist under those names. | Update the FR/AC wording to the 7-page structure, then record the change in §10 "Changes after iterations". | |
| R-06 | Requirements (evidence) | **medium** | `docs/requirements.md:66, 69, 71` | Three measurable NFRs have no evidence yet: Lighthouse Accessibility ≥ 90, Lighthouse Performance ≥ 85 (only axe and page weight are automated), and Firefox / mobile Safari (only Edge was tested). | Run TC-14 and TC-15 on the deployed site and fill in the evidence. Until then these NFRs are **not verified**. | |
| R-07 | Requirements (docs) | low | `docs/tests.md:280` | Says "T-19 (max page 94 KB)". The latest T-19 output shows `/activities.php=230KB`. The NFR-06 limit (≤ 1 MB) is still met, but the stated number is wrong. | Replace it with the actual value from `docs/test-results/e2e-results-local.json`. | |
| R-08 | Requirements / tests | low | `tests/e2e.cjs:27` | NFR-01 says "no horizontal scrolling from **320px**". The smallest automated viewport is 360 px, and TC-08 uses 375 px. 320 px is untested. | Add a 320 px viewport to the T-03 overflow check. | |
| R-09 | Accessibility | low | `site/education.php:21, 23` | The hidden `<dt>` labels do not match their `<dd>`. "University" labels the school/faculty name, and "2024 — present" labels "3rd year". A screen reader reads "2024 — present: 3rd year". | Use real labels (`School`, `Year of study`) as new translation keys, or replace the `dl` with plain paragraphs. | |
| R-10 | Accessibility | low | `site/education.php:13`, `site/subjects.php:13` | A visually hidden `<h2>` repeats the `<h1>` text, so the heading list reads "Education / Education". | Remove the hidden `h2`, and drop `aria-labelledby` or point it at the `h1`. | |
| R-11 | Accessibility | low | `site/inc/header.php:46` | Language links have both `title="Қазақша"` and a visually hidden "Қазақша". Some screen readers announce the name twice. The `title` tooltip is also unreachable by keyboard. | Remove the `title` attribute. The accessible name already comes from the hidden span. | |
| R-12 | Accessibility | low | `site/assets/css/style.css:280` | The sidebar social links (`.social a`, 14 px text) have no minimum target size. Every other control is ≥ 44 px (DESIGN.md rule). This passes WCAG 2.1 AA but breaks the project's own rule. | Add `display:inline-flex; min-height:44px; align-items:center` to `.social a`. | |
| R-13 | Security | low | `site/inc/bootstrap.php:49-50`, `site/inc/i18n.php:199` | `is_https()` trusts a client-supplied `X-Forwarded-Proto`. `absolute_url()` builds canonical/hreflang URLs from the `Host` header (characters are filtered, the value is not). Impact is limited to the requester's own response, and there is no shared cache. | Put the public origin in a constant, e.g. `SITE_URL`, after deployment and use it in `absolute_url()`. Keep the `X-Forwarded-Proto` check, since InfinityFree needs it, and document why. | |
| R-14 | Maintainability | low | `site/inc/i18n.php:73, 80`; `site/inc/header.php:63` | State is passed through globals (`$LANG`, `$STRINGS`, `$FALLBACK`, `$PAGE`). `render_header()` now also writes `$PAGE` as a side effect. This works but is implicit, and `lang_url()` silently falls back to `home` if called before `render_header()`. | Acceptable at this size. Alternatively use a small `final class I18n` with static state. At minimum, document the call order in AGENTS.md. | **Rejected** — globals are justified for a site of this size |
| R-15 | Maintainability | low | `site/.htaccess:22-25` + `site/inc/bootstrap.php:41-45` | The security headers are defined twice, and CSP exists only in PHP, so static files get no CSP. Two sources of truth can drift. | Keep one list, e.g. only `.htaccess` with `Header always set` including CSP, with PHP as a fallback guarded by a comment. Or accept the duplication and note it in `AGENTS.md`. | |
| R-16 | Maintainability | low | `site/.htaccess:40-45` | The second `<FilesMatch "^\.htaccess$">` is dead config: `^\.` in the first block already covers `.htaccess`. | Delete lines 43-45. | |
| R-17 | Maintainability (docs) | low | `AGENTS.md:37-39` | The structure lists `docs/ai-log.md`, `docs/review.md` and `docs/reflection.md`. Two of them do not exist yet. | Create them (planned T7/T8) or mark them "to be added". | |

### 2. Requirement status (axis 1)

✅ met · ⚠ partly / not verified · ❌ not met

| ID | Status | Note |
|---|---|---|
| FR-01, AC-01 | ✅ | Home: name, photo, intro, cards for all sections |
| FR-02, AC-02 | ✅ | Same page in kk/ru/en, correct `<html lang>` (T-02, T-06) |
| FR-03, AC-03 | ✅ | `?lang=` in URL + 1-year cookie (T-07) |
| FR-04, AC-04 | ✅ | Education page |
| FR-05, AC-05 | ✅ / ⚠ | Content is present, but on Subjects, not on Education as the text says (R-05) |
| FR-06, AC-06 | ✅ / ⚠ | Content is present, on Activities (R-05) |
| FR-07, AC-07 | ✅ / ⚠ | Split between Projects and Plans (R-05) |
| FR-08, AC-08 | ✅ | Contact links. External targets: manual TC-07 |
| FR-09, AC-09, AC-10 | ✅ | Server + JS validation, translated messages, input kept, CSRF, honeypot, mailto, no storage |
| FR-10, AC-13 | ❌ | Privacy text on Contact exists, but the footer link is never rendered (R-01) |
| FR-11, AC-14 (404) | ✅ | 404 with translated text and status 404 (the 404 page itself also hits R-01) |
| AC-14 (HTTPS) | ⚠ | Redirect rule exists; can only be verified after deployment (TC-20) |
| FR-12 | ✅ | Navigation + `aria-current` on all pages (T-08) |
| NFR-01, AC-11 | ✅ / ⚠ | No overflow at 360/768/1366 px; 320 px untested (R-08) |
| NFR-02 | ✅ | All sections ≤ 1 click via the menu |
| NFR-03, AC-12 | ⚠ | axe 0 violations, skip link, focus, alt, contrast OK; Lighthouse not run (R-06); minor issues R-09…R-12 |
| NFR-04 | ✅ | No phone/address/grades, no third-party requests, nothing stored |
| NFR-05 | ⚠ | Escaping, validation, CSRF, headers OK; error disclosure (R-03), no HSTS (R-04) |
| NFR-06 | ⚠ | Page ≤ 1 MB, images ≤ 200 KB; Lighthouse Performance not run (R-06) |
| NFR-07 | ✅ | 154 identical keys in 3 languages, shared partials, AGENTS.md |
| NFR-08 | ⚠ | Only Edge/Chromium tested (R-06); works without JS (T-13) |
| NFR-09 | ⚠ | UTF-8 header + meta, Kazakh glyphs covered by font; deployed check pending (TC-21) |

### 3. Security checks with no findings
- **XSS:** every output goes through `t()` / `e()`. The form payload `<script>` is rendered as text (T-14).
- **Include by user input:** only `lang/<whitelisted>.php` is included (`i18n.php:76`). `?lang=../../etc/passwd`, `?lang=xx`, `?lang=<script>` and `?lang[]=` are ignored.
- **Internal folders:** `inc/` and `lang/` return 404, both through `.htaccess` and through PHP guards.
- **Secrets:** none in the repository (`git grep` for password/token/api_key/ftp).
- **Honeypot and CSRF:** present. A request without a token is rejected (T-16).

### 4. Owner decisions (06.12.2026)

| Decision | Findings |
|---|---|
| Accepted | R-01, R-02, R-03 |
| Corrected (accepted with the owner's change) | R-04 |
| Rejected | R-14 |
| Accepted (second round, 06.12.2026 evening) | R-05 — page names in FR-05…07 / AC-05…07 updated; R-06 — evidence added (Lighthouse TC-14, Firefox and phone TC-15); R-07 — T-19 figure corrected in `tests.md`; R-17 — `ai-log.md` and `reflection.md` now exist |
| Deferred — low priority (no change to the released site) | R-08 (320 px viewport), R-09, R-10, R-11, R-12 (minor accessibility polish; axe-core 0 violations, Lighthouse Accessibility 100), R-13 (forwarded-header trust), R-15 (duplicate header definitions), R-16 (dead `.htaccess` block) |

After the fixes in `066be69`: FR-10 / AC-13 met (footer privacy link on every page, T-20),
`node tests/e2e.cjs` 20/20 PASS, `php tests/check_i18n.php` PASS, `php tools/check_i18n.php` OK.


## 8. Запуск (T8)

*Источник: `docs/deployment.md`*

| Item | Value |
|---|---|
| Public URL | https://arsenabilmazhin.freedev.app/ |
| Repository | https://github.com/Xazaart/tsis01-personal-site (public, branch `main`) |
| Deployed commit | `4f416be` (`4f416bee54ebcbb18bc298f3356581468cedf428`) — last commit that changed `site/` |
| Launch date | 06.12.2026 (first upload ≈ 18:50, current version uploaded ≈ 19:30, GMT+5) |
| Hosting | InfinityFree, free plan, free `freedev.app` subdomain, free SSL certificate |
| Upload method | ZIP of the contents of `site/` → File Manager → Extract into `htdocs/` |

### Launch checks (06.12.2026)

| Check | Result | Evidence |
|---|---|---|
| All 7 pages × 3 languages return 200 with correct `<html lang>` | PASS (21/21) | agent probe, headless Edge |
| `http://` → `https://`, path and query kept | PASS | owner + agent probe (TC-20) |
| HSTS, CSP, `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options` | PASS | response headers |
| Unknown URL → translated 404; `/inc/…`, `/lang/…` → 404; `README.md` → 403 | PASS | agent probe |
| `?lang=../../etc/passwd` ignored | PASS | agent probe |
| No 4xx/5xx resources on any page | PASS | agent probe (TC-22) |
| Lighthouse desktop 100/100/100/100, mobile 96/100/100/100 (Home) | PASS | `screenshots/deployed-lighthouse-*.png` (TC-14) |
| Test with another person (ААБ) | PASS — "everything works well" | TC-23 |

### Screenshots of the deployed site

![Home, Kazakh, desktop](docs/screenshots/deployed-desktop-home-kk.png)

![Activities, English, desktop](docs/screenshots/deployed-desktop-activities-en.png)

![Education, Russian, mobile](docs/screenshots/deployed-mobile-education-ru.png)

![Lighthouse desktop](docs/screenshots/deployed-lighthouse-desktop-scores.png)

### Problems during launch

| Problem | Cause | Fix |
|---|---|---|
| First upload: every PHP page HTTP 500, CSS 404 | Only top-level files were uploaded; `inc/`, `lang/`, `assets/` missing | Re-upload as one ZIP and extract on the server |
| Owner did not see the redesign | `.htaccess` lets browsers cache CSS for 7 days | Asset URLs with `?v=<file modification time>` |
| HTTP 502 for a few minutes | Full automated test run (~200 requests) against the free host | Rule in `tests.md`: no automated load tests against the host |

### Limitations

- Free hosting: limited CPU/requests per account (bursts of requests get HTTP 502), occasional
  downtime, no SLA; first visit may pass through InfinityFree's browser check (`?i=1` in the URL).
- `mail()` is disabled on the free plan, so the contact form prepares an e-mail in the
  visitor's own mail app instead of sending it from the server (design.md D-2).
- Free subdomain (`*.freedev.app`), no custom domain (buying one was not allowed).
- PHP errors are hidden from visitors (review R-03) and go only to the server log.
- Deployment is manual (ZIP upload); there is no automatic deployment from GitHub.
- Content is limited to the facts the owner provided (no public projects or
  extracurricular activities yet).


## 9. Рефлексия

*Слова владельца (сообщение от 06.12.2026) выделены курсивом. Остальной текст собран агентом
из фактов `docs/ai-log.md`, `docs/review.md` и `docs/tests.md`; владелец его проверил и подтвердил.*

### Что получилось

За одну рабочую сессию 06.12.2026 из задания получился опубликованный сайт
https://arsenabilmazhin.freedev.app/: 7 страниц на казахском, русском и английском, PHP 8 без
базы данных, бесплатный хостинг InfinityFree с HTTPS. Вместе с сайтом готовы требования,
описание приватности, дизайн с UML-диаграммами, тест-план, агентное ревью и журнал работы с AI.
Lighthouse на опубликованной главной: десктоп 100/100/100/100, мобильный 96/100/100/100.

*Мне понравилось всё. Особенно понравились удобные вкладки, между которыми можно перемещаться.*
Каждый раздел — отдельная страница со своим адресом, а язык переключается на той же странице,
поэтому по сайту легко ходить и на компьютере, и на телефоне. *На телефоне всё работает.*

### Что было трудно

*Труднее всего было придумать, что добавить на сайт.* Правило в `AGENTS.md` запрещало агенту
выдумывать факты, поэтому весь текст опирается только на то, что я сам рассказал о себе в
`docs/content.md`. Когда я попросил сделать тексты длиннее, агент расширил 25 строк без новых
фактов и отдельно показал 5 предложений, которые выражают мнение от моего имени, — я их
проверил и подтвердил. *Если бы было возможно, я бы добавил больше текста, но пока не получится,
потому что у меня не хватает достижений. В будущем текста будет больше.* Разделы «Проекты» и
«Внеучебная деятельность» сейчас короткие именно поэтому.

### Чему я научился, работая с AI

1. **Проверка важнее генерации.** Самая серьёзная ошибка — опечатка `date_creat()` в подвале,
   из-за которой каждая страница обрывалась ошибкой PHP, — прошла все 19 автотестов, потому что
   браузер сам «чинит» обрезанный HTML. Её нашёл только второй проход AI в роли строгого
   ревьюера (R-01). После этого добавлен тест T-20, который проверяет сырой HTML.
2. **Решения остаются за мной.** Из замечаний ревью три я принял, одно (HSTS) изменил —
   включить только после проверки HTTPS на хостинге, одно (переписать глобальные переменные в
   класс) отклонил как лишнее для сайта такого размера. Первый дизайн мне не понравился, и
   агент сделал новый — тёмный, в осенних цветах, в стиле Spotify и Pinterest, но без их цветов.
3. **Приватность нужно проверять до публикации.** Перед первым push агент нашёл моё отчество в
   документах и студенческий ID в отчёте; они не попали в публичный репозиторий. Телефон, адрес,
   оценки и документы на сайте не публикуются, фото с друзьями — только с их разрешения.
4. **У бесплатного хостинга есть ограничения.** Полный автотест на хостинге вызвал HTTP 502 на
   несколько минут, кэш браузера скрыл новый дизайн, а первая загрузка без вложенных папок
   давала ошибку 500. Каждая проблема записана в `docs/deployment.md` вместе с решением.

### Что я сделал бы иначе

- Сразу загружать сайт на хостинг одним ZIP-архивом и сразу включать версии CSS/JS в адресах,
  чтобы не терять время на поиск причин ошибок 500 и старого дизайна.
- Раньше обсудить с агентом дизайн на примерах, чтобы не переделывать его после первой версии.

### Дальнейшие планы

Когда появятся новые проекты и достижения, я добавлю их в `docs/content.md` и в языковые файлы
сайта — структура страниц для этого уже готова, и все три языка обновляются из одного места.


## Приложение: лицензии

*Источник: `docs/design.md` §5*

### 5. Reused components and licences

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
