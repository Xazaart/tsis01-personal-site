# Requirements baseline and Agile plan (T1)

## 1. Context
| Item | Value |
|---|---|
| Product | Personal portfolio website of Arsen Abilmazhin |
| Owner / developer | Arsen Abilmazhin (KBTU, School of Information Technology and Engineering, Information Systems, 3rd year) |
| Course | Software Engineering — TSIS #01 |
| Hosting | InfinityFree, free subdomain, HTTPS |

## 2. Target audience and user goals
| Audience | Goal on the site |
|---|---|
| Teacher / assessor | Check the required content, languages, quality and engineering evidence |
| Recruiters / backend team leads (e.g. at Plata) | Quickly understand education, skills and how to get in touch |
| Classmates, KBTU community | Learn who Arsen is, his interests, contact him |
| Kazakh-, Russian- and English-speaking visitors | Read the same content in their preferred language |

## 3. Scope
**In scope:** Home, Education (KBTU, major, previous school, completed subjects),
Subjects, Activities (hobbies, achievement, extracurricular), Projects, Plans, Contact
(links, contact form, privacy statement), 404 page; kk/ru/en; responsive; accessible.

**Exclusions (out of scope):** login/authentication and private areas, database,
blog/CMS, comments, analytics/trackers, payment, custom domain purchase,
publishing grades, documents, phone number, home address or ID numbers.

## 4. Constraints
- Free InfinityFree hosting: PHP 8, no paid features, `mail()` is not available on
  free plans, limited resources, occasional downtime.
- No purchases (hosting, domains, AI subscriptions).
- Individual work; only truthful information.
- Deadline: 06.12.2026 23:59:59.

## 5. Risks
| ID | Risk | Likelihood | Impact | Mitigation |
|---|---|---|---|---|
| R-01 | Oversharing personal data | M | H | Content classification (privacy.md), no phone/address/grades |
| R-02 | Incorrect Kazakh/Russian translation | M | M | Owner reviews every string; native speaker check |
| R-03 | AI invents facts | M | H | AGENTS.md rule "no invented facts", manual content review |
| R-04 | Hosting downtime / SSL delay | M | M | Test early, keep source in git as backup |
| R-05 | Contact form abuse (spam, injection) | M | M | Server validation, CSRF token, honeypot, escaping, no storage |
| R-06 | Deadline is tight | H | H | Prioritised backlog, MVP first |

## 6. Functional requirements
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

## 7. Non-functional requirements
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

## 8. User stories and acceptance criteria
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

## 9. Prioritised backlog (MoSCoW, story points)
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

## 10. Changes after iterations / checkpoints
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
