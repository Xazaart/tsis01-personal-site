# Deployment and launch (T8)

| Item | Value |
|---|---|
| Public URL | https://arsenabilmazhin.freedev.app/ |
| Repository | https://github.com/Xazaart/tsis01-personal-site (public, branch `main`) |
| Deployed commit | `4f416be` (`4f416bee54ebcbb18bc298f3356581468cedf428`) — last commit that changed `site/` |
| Launch date | 06.12.2026 (first upload ≈ 18:50, current version uploaded ≈ 19:30, GMT+5) |
| Hosting | InfinityFree, free plan, free `freedev.app` subdomain, free SSL certificate |
| Upload method | ZIP of the contents of `site/` → File Manager → Extract into `htdocs/` |

## Launch checks (06.12.2026)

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

## Screenshots of the deployed site

![Home, Kazakh, desktop](screenshots/deployed-desktop-home-kk.png)

![Activities, English, desktop](screenshots/deployed-desktop-activities-en.png)

![Education, Russian, mobile](screenshots/deployed-mobile-education-ru.png)

![Lighthouse desktop](screenshots/deployed-lighthouse-desktop-scores.png)

## Problems during launch

| Problem | Cause | Fix |
|---|---|---|
| First upload: every PHP page HTTP 500, CSS 404 | Only top-level files were uploaded; `inc/`, `lang/`, `assets/` missing | Re-upload as one ZIP and extract on the server |
| Owner did not see the redesign | `.htaccess` lets browsers cache CSS for 7 days | Asset URLs with `?v=<file modification time>` |
| HTTP 502 for a few minutes | Full automated test run (~200 requests) against the free host | Rule in `tests.md`: no automated load tests against the host |

## Limitations

- Free hosting: limited CPU/requests per account (bursts of requests get HTTP 502), occasional
  downtime, no SLA; first visit may pass through InfinityFree's browser check (`?i=1` in the URL).
- `mail()` is disabled on the free plan, so the contact form prepares an e-mail in the
  visitor's own mail app instead of sending it from the server (design.md D-2).
- Free subdomain (`*.freedev.app`), no custom domain (buying one was not allowed).
- PHP errors are hidden from visitors (review R-03) and go only to the server log.
- Deployment is manual (ZIP upload); there is no automatic deployment from GitHub.
- Content is limited to the facts the owner provided (no public projects or
  extracurricular activities yet).
