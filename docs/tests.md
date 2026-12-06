# Test plan, traceability and defect log (T6)

Source of requirements: [`requirements.md`](requirements.md) (FR-01…FR-12, NFR-01…NFR-09,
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

## 1. Test cases

### TC-01 — Home page: introduction and language selector
- **Req:** AC-01 · US-01 · FR-01, FR-02
- **Env:** L, D
- **Steps:** 1) Open `/` in a fresh private window. 2) Look at the first screen.
- **Expected:** Name, photo, `h1` greeting, 2 introduction paragraphs, "Get in touch" button and cards for all 6 sections are visible; the language selector ҚАЗ · РУС · ENG is visible without opening any menu (desktop and mobile).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Home loads in kk/ru/en with name, photo, intro, "Get in touch" button and 6 section cards; selector ҚАЗ · РУС · ENG visible on desktop and mobile. Automated: T-01 (HTTP 200), T-02 (`<html lang>`, no untranslated keys), T-04 (photo loads). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-01, T-02, T-04 | `screenshots/deployed-desktop-home-kk.png`, `local-mobile-home-kk.png` |

### TC-02 — Navigation on every page
- **Req:** AC-01 · US-01 · FR-12, NFR-02
- **Env:** L, D
- **Steps:** 1) On each of the 7 pages click every item of the main menu. 2) Check which item is highlighted. 3) Count clicks from any page to any section.
- **Expected:** 7 menu items on every page; every link opens the right page (HTTP 200); exactly one item is highlighted and has `aria-current="page"`; any section is reachable in ≤ 2 clicks.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| 7 menu links work on every page, exactly one `aria-current="page"`. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-08 | e2e output |

### TC-03 — Switching between three languages from every page
- **Req:** AC-02 · US-02 · FR-02, NFR-09
- **Env:** L, D
- **Steps:** For each of the 7 pages: 1) open it in RU; 2) click ҚАЗ; 3) click ENG; 4) click РУС.
- **Expected:** After every click the **same page** opens in the selected language; all text (menu, headings, buttons, footer, `<title>`) is in that language; `<html lang>` = `kk` / `ru` / `en`; the active language is highlighted. 21 page × language combinations without untranslated text.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Language switch keeps the same page (RU→KK on Education); all 21 page × language combinations have the right `<html lang>` and no untranslated keys; deployed site 21/21. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-02, T-06 | e2e output; deployed probe 06.12.2026 |

### TC-04 — Chosen language is remembered
- **Req:** AC-03 · US-02 · FR-03
- **Env:** L, D
- **Steps:** 1) Open `/?lang=en`. 2) Open `/plans.php` by typing the URL **without** `?lang`. 3) Close the tab, open `/` again.
- **Expected:** Steps 2 and 3 show English (cookie `lang=en`, 1 year, HttpOnly, SameSite=Lax).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Page opened without `?lang` is shown in the remembered language. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-07 | e2e output |

### TC-05 — Education and Subjects content
- **Req:** AC-04, AC-05 · US-03 · FR-04, FR-05
- **Env:** L, D
- **Steps:** 1) Open Education in each language. 2) Open Subjects in each language. 3) Compare with `docs/content.md`.
- **Expected:** KBTU, School of IT and Engineering, Information Systems, 3rd year, 2024 — present, Gymnasium No. 15 Almaty 2011—2024 are shown; 5 subjects each have a one-sentence description; no fact that is not in `content.md`.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Education and Subjects content compared with `content.md` in the pre-release review (E-09) and confirmed by the owner (06.12.2026); pages load in 3 languages (T-01, T-02). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-01, T-02 + review | `docs/prerelease-review.md`; `screenshots/deployed-mobile-education-ru.png` |

### TC-06 — Activities, Projects and Plans content
- **Req:** AC-06, AC-07 · US-04, US-05 · FR-06, FR-07
- **Env:** L, D
- **Steps:** 1) Open Hobbies & achievements, Projects, Plans in each language.
- **Expected:** Cooking/baking text + photo, grant 2023 text + photo with caption, extracurricular statement; skills with source course; GitHub link opens `github.com/Xazaart` in a new tab; Plata backend-developer goal shown.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Activities, Projects, Plans content compared with `content.md` (pre-release review, owner confirmation 06.12.2026); both photos load (T-04); GitHub link `https://github.com/Xazaart` has `target="_blank"` (rendered HTML). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-02, T-04 + review | `screenshots/deployed-desktop-activities-en.png` |

### TC-07 — Links (internal, external, contact)
- **Req:** AC-08 · US-06 · FR-08, NFR-02
- **Env:** L, D
- **Steps:** 1) On Contact click e-mail, Telegram, Instagram, GitHub. 2) Click the profile links in the sidebar. 3) Click the Home cards and the "Privacy" link in the footer. 4) Run a link checker (e.g. W3C Link Checker) on the deployed site.
- **Expected:** `mailto:abilmazinarsen@gmail.com` opens the mail app; Telegram → `t.me/Xazzart`, Instagram → `instagram.com/xazaart`, GitHub → `github.com/Xazaart`, external links open in a new tab; no broken links.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Link targets checked in the rendered Contact page (agent, 06.12.2026): `mailto:abilmazinarsen@gmail.com`, `https://t.me/Xazzart`, `https://www.instagram.com/xazaart/`, `https://github.com/Xazaart`, external links `target="_blank" rel="noopener noreferrer"`; internal links T-08; no 4xx/5xx on the deployed site (TC-22). External sites themselves were not opened by the agent. | PASS — T-08 + HTML check | agent check 06.12.2026 |

### TC-08 — Responsive layout at 375 / 768 / 1280 px
- **Req:** AC-11 · US-07 · NFR-01
- **Env:** L, D (DevTools device toolbar + real phone)
- **Steps:** 1) Open each page at 375 px, 768 px and 1280 px width. 2) Scroll to the bottom. 3) Rotate the phone.
- **Expected:** No horizontal scrolling; 375 px — top bar with menu button, switcher visible, cards 1 per row; 768 px — horizontal menu, cards 2 per row; 1280 px — sticky left sidebar, content ≤ 720 px; images scale, text readable without zoom.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| No horizontal scroll at 360 / 768 / 1366 px on all 21 page/language combinations (T-03); layouts checked on screenshots; owner: "on the phone everything works". e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-03 | `screenshots/local-mobile-*.png`, `local-tablet-*.png`, `local-desktop-*.png` |

### TC-09 — Mobile menu
- **Req:** AC-11 · US-07 · NFR-01, NFR-03
- **Env:** L, D (375 px)
- **Steps:** 1) Tap "Menu". 2) Tap a menu item. 3) Open the menu again and press Esc (keyboard) / tap "Menu" again.
- **Expected:** The menu opens and closes; `aria-expanded` switches `true`/`false`; Esc closes it and focus returns to the button; with JavaScript disabled the menu is always visible.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Menu opens/closes, `aria-expanded` true/false, Escape closes. JS-disabled behaviour not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-09 | `screenshots/local-mobile-menu-open-ru.png` |

### TC-10 — Contact form: empty fields (three languages)
- **Req:** AC-09 · US-06 · FR-09, NFR-03
- **Env:** L, D
- **Steps:** For KK, RU and EN: 1) open Contact; 2) press the submit button without filling anything; 3) repeat with JavaScript disabled.
- **Expected:** Errors appear under each field in the **current language** (KK «Атыңызды енгізіңіз.», RU «Введите ваше имя.», EN «Please enter your name.»); fields get a red border and `aria-invalid="true"`; focus moves to the first invalid field; without JS the server shows the same messages plus an error summary.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Empty form: Kazakh error, `aria-invalid="true"`, focus on first field with JS (T-12); without JS the server shows the errors in Russian (T-13). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-12, T-13 | `screenshots/local-form-errors-ru.png` |

### TC-11 — Contact form: invalid e-mail and length limits
- **Req:** AC-09 · US-06 · FR-09, NFR-05
- **Env:** L, D
- **Steps:** 1) Name `A`, e-mail `not-an-email`, message `short`. 2) Submit with JS on, then with JS off. 3) Name of 81 characters.
- **Expected:** Messages: name 2–80 characters, valid e-mail (example name@example.com), message 10–2000 characters — in the current language; entered values are kept after the server round-trip.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Invalid e-mail and too-short message give the translated messages, input kept after the server round-trip (T-13). The 81-character name case is not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-13 | e2e output |

### TC-12 — Contact form: valid submission and honeypot
- **Req:** AC-10 · US-06 · FR-09, NFR-04, NFR-05
- **Env:** L, D
- **Steps:** 1) Fill valid name, e-mail, message → submit. 2) Click "Open e-mail draft". 3) In DevTools make the hidden field `website` visible, fill it, submit valid data. 4) Send a POST without the `csrf` field (e.g. `curl -d "name=Bot&email=b@example.com&message=hello world"`).
- **Expected:** 1–2) Success message; the mail app opens with recipient, subject and message prefilled; nothing is stored on the server (no files/DB). 3) Honeypot: the page shows success but the link contains no message. 4) Response contains "The form has expired" — no success.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Valid submission shows success and a `mailto:` draft to the owner (T-15); POST without CSRF token rejected (T-16); nothing is stored (no DB/file writes in the code). Honeypot case not automated. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-15, T-16 | e2e output |

### TC-13 — Keyboard navigation and visible focus
- **Req:** AC-12 · US-07 · NFR-03
- **Env:** L, D
- **Steps:** 1) Load Home, press Tab. 2) Press Enter on "Skip to content". 3) Tab through the whole page, the language switcher and the form; submit the form with Enter.
- **Expected:** First Tab shows "Skip to content"; Enter moves focus to `<main>`; every link/button/field shows a clearly visible orange focus outline (teal in design v1); order is logical; no keyboard trap; touch targets ≥ 44 × 44 px.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| First Tab focuses visible "Skip to content" (T-10); focused links show a 3 px solid orange outline (T-11); no keyboard trap observed. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-10, T-11 | e2e output |

### TC-14 — Alt text, contrast, Lighthouse Accessibility ≥ 90
- **Req:** AC-12 · US-07 · NFR-03
- **Env:** D (Chrome DevTools → Lighthouse, mode "Navigation", Mobile and Desktop)
- **Steps:** 1) Run Lighthouse (Accessibility, Performance, Best Practices, SEO) on Home, Activities and Contact. 2) Inspect every `<img>` for `alt`. 3) Check text contrast with DevTools colour picker or WebAIM Contrast Checker.
- **Expected:** Accessibility ≥ 90 on all three pages; all images have meaningful translated `alt`; text contrast ≥ 4.5 : 1 (body 12.3 : 1, links 5.5 : 1 per DESIGN.md).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| PageSpeed Insights / Lighthouse on the deployed Home page (EN), 06.12.2026 19:36 GMT+5. **Desktop:** Performance 100, Accessibility 100, Best Practices 100, SEO 100 (FCP 0.3 s, LCP 0.5 s, TBT 0 ms, CLS 0). **Mobile:** Performance 96, Accessibility 100, Best Practices 100, SEO 100 (FCP 1.2 s, LCP 2.4 s, CLS 0). Alt texts present on all images (e2e T-02); all colour pairs ≥ 4.5 : 1 (DESIGN.md v2). Activities and Contact pages not measured with Lighthouse separately (axe-core 0 violations on all pages, T-05). | Pass (Home) | `docs/screenshots/deployed-lighthouse-desktop-scores.png`, `deployed-lighthouse-desktop-details.png`, `deployed-lighthouse-mobile-scores.png`, `deployed-lighthouse-mobile-details.png` |

### TC-15 — Browser compatibility
- **Req:** US-07 · NFR-08
- **Env:** D — Chrome (desktop), Firefox (desktop), Safari on iPhone **or** Chrome on Android
- **Steps:** In each browser open Home, Activities, Contact; switch language; open the mobile menu (phone); submit an empty form.
- **Expected:** Same layout and behaviour in all browsers; fonts (Inter) load; images (WebP or JPEG fallback) show; form messages work.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Desktop Microsoft Edge (Chromium): agent, all pages, 06.12.2026 (e2e 20/20 locally, deployed probe 21/21). Phone: owner, 06.12.2026 — "on the phone everything works" (browser not recorded). Firefox (desktop): owner, 06.12.2026 — works. | Pass | Owner's message 06.12.2026; agent probe log |

### TC-16 — Error handling: 404 page
- **Req:** AC-14 · US-08 · FR-11
- **Env:** L (`/404.php`), D (any unknown URL)
- **Steps:** 1) Open `/does-not-exist` and `/abc/def.php`. 2) Switch language on the 404 page. 3) Open `/inc/bootstrap.php` and `/lang/kk.php`.
- **Expected:** HTTP 404 with the styled, translated "Page not found" page and a link home (also from nested paths — CSS/images load); internal folders return 404, no PHP source or text arrays are shown.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| 404 status with translated text and complete HTML; `inc/` and `lang/` return 404 (T-17); same on the deployed site (agent probe). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-17 | e2e output; deployed probe 06.12.2026 |

### TC-17 — Error handling: invalid `?lang=` values
- **Req:** AC-02 · US-02 · NFR-05
- **Env:** L, D
- **Steps:** Open `/?lang=xx`, `/?lang=../../etc/passwd`, `/education.php?lang=<script>alert(1)</script>`, `/?lang[]=kk`.
- **Expected:** No error, no warning, no file disclosure; the value is ignored and the page is shown in the cookie / browser / default language; nothing from the parameter appears unescaped in the HTML.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| `?lang=xx`, `?lang=../../etc/passwd`, `?lang[]=kk` → HTTP 200, default `<html lang="kk">`, no PHP warning, no file content; `?lang=<script>…` → nothing unescaped in the HTML (agent check, local, 06.12.2026; `../../etc/passwd` also on the deployed site). | PASS — agent check | agent check 06.12.2026 |

### TC-18 — Privacy statement
- **Req:** AC-13 · US-08 · FR-10, NFR-04
- **Env:** L, D
- **Steps:** On every page click "Privacy" in the footer, in all three languages.
- **Expected:** Contact page opens at `#privacy`; 5 statements in the current language (no trackers, technical cookies only, form stores nothing, hosting logs, no phone/address/grades).

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Footer privacy link in the current language on every page (T-20); privacy statement on Contact. e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-20 | e2e output |

### TC-19 — Security: escaping and headers
- **Req:** US-08 · NFR-05
- **Env:** L, D
- **Steps:** 1) Submit `<script>alert(1)</script>` as name and `"><img src=x onerror=alert(1)>` as message with an invalid e-mail. 2) DevTools → Network → response headers of `/`.
- **Expected:** 1) No alert; the text is shown literally inside the field. 2) `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `X-Frame-Options: DENY` present.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| XSS payloads rendered as text (T-14); CSP, nosniff, Referrer-Policy present (T-18); `X-Frame-Options` present on the deployed site (agent probe). e2e `node tests/e2e.cjs`, local, 06.12.2026 20:55 — 20/20 PASS | PASS — T-14, T-18 | e2e output; deployed probe 06.12.2026 |

### TC-20 — Deployed site: HTTPS and redirect from HTTP
- **Req:** AC-14 · US-08 · NFR-05
- **Env:** D
- **Steps:** 1) Open `http://<subdomain>/` and `http://<subdomain>/contact.php?lang=kk`. 2) Click the padlock → certificate.
- **Expected:** Both redirect (301) to the `https://` URL with the same path and query; valid certificate, no mixed-content warnings in the console.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Owner, 06.12.2026: `http://arsenabilmazhin.freedev.app/` redirects to `https://…`. Agent check (headless Edge): `http://…/contact.php?lang=kk` → `https://…/contact.php?lang=kk`, valid certificate, `Strict-Transport-Security: max-age=31536000` present. | Pass | Owner observation; agent probe log 06.12.2026 |

### TC-21 — Deployed site: Cyrillic and Kazakh letters
- **Req:** AC-02 · US-02 · NFR-09
- **Env:** D
- **Steps:** 1) Open the KK version of every page. 2) Find the letters ә ғ қ ң ө ұ ү һ і (e.g. «Арсен Әбілмәжін», «Қызығушылық», «Ақпараттық жүйелер»). 3) View page source → `<meta charset>`; Network → `Content-Type`.
- **Expected:** All letters render in the Inter font (no boxes "□" or question marks); `charset=UTF-8` in header and meta; RU text renders correctly.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Agent check (headless Edge), 06.12.2026: all 7 pages in KK return 200, `<html lang="kk">`, Kazakh letters ә ғ қ ң ө ұ ү һ і present in the page text; no font or resource errors (TC-22). Owner's phone, 06.12.2026: "on the phone everything works". | Pass | agent probe log 06.12.2026 |

### TC-22 — Deployed site: all resources load (no 404)
- **Req:** NFR-06 · Definition of Done
- **Env:** D
- **Steps:** DevTools → Network (Disable cache) → reload every page; filter by status 4xx/5xx; check the Console.
- **Expected:** All CSS, JS, fonts, images, favicon return 200/304; no console errors; each page ≤ 1 MB transferred.

| Actual result | Pass/Fail | Evidence (screenshot) |
|---|---|---|
| Agent check (headless Edge), 06.12.2026: 21 page/language loads on the deployed site, **0 responses with status 4xx/5xx** (CSS, JS, fonts, images, favicon all loaded); footer privacy link and new design present on every page. | Pass (agent) | agent probe log 06.12.2026 |

### TC-23 — Manual user test with another person
- **Req:** all US · Task 6 ("at least one other person")
- **Env:** D, tester's own phone
- **Steps:** Give the URL only. Tasks: 1) find where Arsen studied before KBTU; 2) switch the site to Kazakh; 3) find his GitHub; 4) send him a message via the form. Observe silently, note problems.
- **Expected:** All 4 tasks completed without help; problems noted in the defect log.

| Tester (initials) | Date | Actual result | Pass/Fail | Evidence |
|---|---|---|---|---|
| ААБ | 06.12.2026 | Tester used the deployed site and reported that everything works well. | Pass | Tester's message to the owner (06.12.2026) |

---

## 2. Traceability (AC → US → FR/NFR → TC → result)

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

## 3. Defect log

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
