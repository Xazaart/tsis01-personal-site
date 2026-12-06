# Agentic code review (T7)

**Reviewer:** AI agent (Claude Code, Claude Opus 5.5), role "strict code reviewer".
**Scope:** the whole repository at commit `86912b8`, checked against `docs/requirements.md`.
**Rule:** report only, no fixes. The owner decides what happens to each finding (last column).
**Method:** read every PHP/JS/CSS/.htaccess file; ran the local server
(`php -S localhost:8000 -t site`), `curl` on all pages, `php tests/check_i18n.php`,
`php tools/check_i18n.php`, `node tests/e2e.cjs` (19/19 PASS, see R-02 for why that is misleading).

Severity: **high** = requirement broken or security impact · **medium** = partial compliance or
a real risk on the host · **low** = quality / hygiene.

## 1. Findings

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

## 2. Requirement status (axis 1)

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

## 3. Security checks with no findings
- **XSS:** every output goes through `t()` / `e()`. The form payload `<script>` is rendered as text (T-14).
- **Include by user input:** only `lang/<whitelisted>.php` is included (`i18n.php:76`). `?lang=../../etc/passwd`, `?lang=xx`, `?lang=<script>` and `?lang[]=` are ignored.
- **Internal folders:** `inc/` and `lang/` return 404, both through `.htaccess` and through PHP guards.
- **Secrets:** none in the repository (`git grep` for password/token/api_key/ftp).
- **Honeypot and CSRF:** present. A request without a token is rejected (T-16).

## 4. Owner decisions (06.12.2026)

| Decision | Findings |
|---|---|
| Accepted | R-01, R-02, R-03 |
| Corrected (accepted with the owner's change) | R-04 |
| Rejected | R-14 |
| Accepted (second round, 06.12.2026 evening) | R-05 — page names in FR-05…07 / AC-05…07 updated; R-06 — evidence added (Lighthouse TC-14, Firefox and phone TC-15); R-07 — T-19 figure corrected in `tests.md`; R-17 — `ai-log.md` and `reflection.md` now exist |
| Deferred — low priority (no change to the released site) | R-08 (320 px viewport), R-09, R-10, R-11, R-12 (minor accessibility polish; axe-core 0 violations, Lighthouse Accessibility 100), R-13 (forwarded-header trust), R-15 (duplicate header definitions), R-16 (dead `.htaccess` block) |

After the fixes in `066be69`: FR-10 / AC-13 met (footer privacy link on every page, T-20),
`node tests/e2e.cjs` 20/20 PASS, `php tests/check_i18n.php` PASS, `php tools/check_i18n.php` OK.
