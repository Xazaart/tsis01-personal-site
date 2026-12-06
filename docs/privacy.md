# Content, privacy and ethics review (T2)

Sources: [`content.md`](content.md) (owner-provided facts) and
[`requirements.md`](requirements.md). Last review: 06.12.2026.

## 1. Content inventory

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

## 2. Asset register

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

## 3. Classification of personal details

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

## 4. Privacy and ethics risk assessment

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

## 5. Contact method without unnecessary data

| Option | Data exposed | Decision |
|---|---|---|
| Phone number | Phone (spam, calls, messenger lookup) | **Rejected** |
| Personal e-mail `abilmazinarsen@gmail.com` | E-mail address only | **Used — owner's choice.** Recommended improvement: create a separate address only for the website (e.g. a new Gmail alias account) and replace `OWNER_EMAIL` in `site/includes/bootstrap.php` |
| Contact form | Nothing published; visitor's own mail app sends the message | **Used** — no server-side storage |
| GitHub `Xazaart` | Public profile | **Used** — professional link |
| Telegram `@Xazzart` | Username (phone number hidden if Telegram privacy setting "Phone number → Nobody" is on) | **Used** — owner set "Phone number → Nobody" on 06.12.2026 |
| Instagram `@xazaart` | Public profile | **Used** — owner's choice; consider making the account private or professional |
| LinkedIn | — | Recommended to add later as a professional link (not created yet) |
