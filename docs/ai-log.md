# AI workflow log (T4, T7)

| Item | Value |
|---|---|
| Vibe-coding platform | Claude Code (VS Code extension), agent mode with file, shell and browser-automation tools |
| Model | Claude Opus 5.5 |
| Session | one working session, 06.12.2026, 17:04–19:45 (Asia/Almaty, GMT+5) |
| Owner / reviewer | Arsen Abilmazhin — wrote every prompt, supplied all facts, approved or rejected each result |
| Evidence | prompts below are quoted from the session transcript; **6 exchanges (E-04, E-07, E-08, E-10, E-11, E-13) are reproduced in full — exact prompt and complete response — in `docs/ai-transcript.md`** (student ID and patronymic redacted); the full raw transcript is kept locally because it contains private data; every result is a git commit in the public repository |
| Paid services | none (no paid AI subscription bought for this project, free hosting) |

## 1. How the work was organised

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

## 2. Exchanges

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

## 3. Where the AI was wrong and how it was caught

| # | Problem caused by the AI | How it was found | Fix |
|---|---|---|---|
| 1 | Typo `date_creat()` in `inc/footer.php` (E-07): every page ended in a PHP fatal error, the footer and privacy link were missing | Not by the tests (19/19 PASS — browsers silently repair truncated HTML). Found by the **agentic review** (R-01) | Typo fixed; new test T-20 checks the raw HTML; defect DEF-08/09 |
| 2 | Texts with claims the owner never made ("from basic syntax to working programs", "future projects will be on GitHub") | Pre-release review against `content.md` (E-09) | 9 sentences rewritten to the owner's words |
| 3 | The owner's patronymic was copied into `docs/content.md` / `docs/privacy.md`, which would become public on GitHub | Agent's own privacy scan before the first push | Removed from all commits before pushing |
| 4 | A full e2e run against the free hosting (~200 requests) triggered HTTP 502 for a few minutes | Observed during the deployed check | Rule added to `docs/tests.md`: never run e2e against the host |
| 5 | `.htaccess` caching (7 days) hid the redesign from the owner | Owner: "I did not notice any changes" | Asset URLs now carry `?v=<file time>` |
| 6 | Instructions "upload the contents of `site/`" were not enough: only top-level files reached the server → HTTP 500 | Agent probed the host (CSS 404, PHP 500) | ZIP package + step-by-step upload instructions |

## 4. Agentic review — accepted / corrected / rejected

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

## 5. Evaluation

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
