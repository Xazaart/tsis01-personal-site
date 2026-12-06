/**
 * Automated browser checks (Microsoft Edge via puppeteer-core + axe-core).
 *
 *   npm install puppeteer-core@23 axe-core@4   (in any folder; set NODE_PATH to its node_modules)
 *   BASE_URL=http://localhost:8000 node tests/e2e.cjs
 *
 * Writes results to docs/test-results/e2e-results.json and screenshots to docs/screenshots/.
 * Exit code 1 if any check fails.
 */
'use strict';

const fs = require('fs');
const path = require('path');
const puppeteer = require('puppeteer-core');
const axeSource = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');

const BASE = (process.env.BASE_URL || 'http://localhost:8000').replace(/\/$/, '');
const EDGE = process.env.BROWSER_PATH || 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe';
const ROOT = path.join(__dirname, '..');
const SHOTS = path.join(ROOT, 'docs', 'screenshots');
const OUT = path.join(ROOT, 'docs', 'test-results');
const PREFIX = process.env.SHOT_PREFIX || 'local';

const PAGES = ['/', '/education.php', '/subjects.php', '/activities.php', '/projects.php', '/plans.php', '/contact.php'];
const LANGS = ['kk', 'ru', 'en'];
const VIEWPORTS = {
  mobile: { width: 360, height: 780, isMobile: true, hasTouch: true, deviceScaleFactor: 2 },
  tablet: { width: 768, height: 1024, isMobile: false, deviceScaleFactor: 1 },
  desktop: { width: 1366, height: 900, isMobile: false, deviceScaleFactor: 1 },
};

const results = [];
function record(id, name, pass, details) {
  results.push({ id, name, pass, details });
  console.log(`${pass ? 'PASS' : 'FAIL'}  ${id}  ${name}${details ? '  — ' + details : ''}`);
}

async function scrollThrough(page) {
  await page.evaluate(async () => {
    for (let y = 0; y < document.body.scrollHeight; y += 400) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 40));
    }
    window.scrollTo(0, 0);
  });
  await page.evaluate(() => Promise.all(Array.from(document.images).filter((i) => !i.complete)
    .map((i) => new Promise((r) => { i.onload = i.onerror = r; }))));
}

(async () => {
  fs.mkdirSync(SHOTS, { recursive: true });
  fs.mkdirSync(OUT, { recursive: true });
  const browser = await puppeteer.launch({ executablePath: EDGE, headless: true, args: ['--no-first-run'] });
  const page = await browser.newPage();
  await page.emulateMediaFeatures([{ name: 'prefers-reduced-motion', value: 'reduce' }]);

  // ---------- T-01..T-03: every page x language x viewport ----------
  let overflow = [], badLang = [], brokenImg = [], axeIssues = [], statusBad = [], missingKeys = [], phpErrors = [];
  for (const [vpName, vp] of Object.entries(VIEWPORTS)) {
    await page.setViewport(vp);
    for (const p of PAGES) {
      for (const lang of LANGS) {
        const url = `${BASE}${p}?lang=${lang}`;
        const resp = await page.goto(url, { waitUntil: 'networkidle0' });
        if (!resp || resp.status() !== 200) statusBad.push(`${url} → ${resp && resp.status()}`);
        // R-02: the raw server HTML must be complete and free of PHP errors (browsers silently repair truncated HTML)
        const raw = resp ? await resp.text() : '';
        if (/(Fatal error|Parse error|Warning|Notice|Deprecated)<\/b>:|(Fatal error|Parse error): /.test(raw)) phpErrors.push(`${url}: PHP error in output`);
        if (!/<\/html>\s*$/.test(raw)) phpErrors.push(`${url}: document not closed`);
        await scrollThrough(page);
        const info = await page.evaluate(() => ({
          lang: document.documentElement.lang,
          sw: document.documentElement.scrollWidth,
          cw: document.documentElement.clientWidth,
          privacy: Array.from(document.querySelectorAll('footer.site-footer a')).map((a) => a.getAttribute('href')).filter((h) => /contact\.php\?lang=[a-z]{2}#privacy$/.test(h)),
          broken: Array.from(document.images).filter((i) => i.naturalWidth === 0).map((i) => i.currentSrc || i.src),
          keys: ((document.body.innerText + ' ' + Array.from(document.querySelectorAll('[alt],[title],[aria-label],meta[content]')).map((n) => n.getAttribute('alt') || n.getAttribute('title') || n.getAttribute('aria-label') || n.getAttribute('content')).join(' ') + ' ' + document.title).match(/\[[a-z_]+\.[a-z_.]+\]/g) || []),
        }));
        if (info.privacy.length !== 1 || !info.privacy[0].includes(`lang=${lang}#`)) phpErrors.push(`${url}: footer privacy link missing`);
        if (info.lang !== lang) badLang.push(`${url} lang=${info.lang}`);
        if (info.sw > info.cw) overflow.push(`${vpName} ${url} (${info.sw}>${info.cw})`);
        if (info.broken.length) brokenImg.push(`${url}: ${info.broken.join(', ')}`);
        if (info.keys.length) missingKeys.push(`${url}: ${info.keys.join(', ')}`);
        if (vpName !== 'tablet') {
          await page.evaluate(axeSource);
          const axe = await page.evaluate(async () => {
            const r = await window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] });
            return r.violations.map((v) => `${v.id} (${v.impact}, ${v.nodes.length})`);
          });
          if (axe.length) axeIssues.push(`${vpName} ${url}: ${axe.join('; ')}`);
        }
        if (lang === 'kk' || (p === '/' && lang !== 'kk')) {
          const name = `${PREFIX}-${vpName}-${(p.replace(/\W|php/g, '') || 'home')}-${lang}.png`;
          await page.screenshot({ path: path.join(SHOTS, name), fullPage: true });
        }
      }
    }
  }
  const total = PAGES.length * LANGS.length;
  record('T-01', `All ${total} page/language combinations return HTTP 200 (3 viewports)`, !statusBad.length, statusBad.join(' | '));
  record('T-02', 'Correct <html lang> on every page and no untranslated keys', !badLang.length && !missingKeys.length, [...badLang, ...missingKeys].join(' | '));
  record('T-03', 'No horizontal scroll at 360 / 768 / 1366 px', !overflow.length, overflow.join(' | '));
  record('T-04', 'All images load (no broken assets)', !brokenImg.length, brokenImg.join(' | '));
  record('T-05', 'axe-core WCAG 2.2 A/AA: 0 violations (mobile + desktop, 42 runs)', !axeIssues.length, axeIssues.join(' | '));

  // ---------- T-06: language switch keeps the page ----------
  await page.setViewport(VIEWPORTS.desktop);
  await page.goto(`${BASE}/education.php?lang=ru`, { waitUntil: 'networkidle0' });
  await Promise.all([page.waitForNavigation(), page.click('.lang-switch a[hreflang="kk"]')]);
  let s = await page.evaluate(() => ({ lang: document.documentElement.lang, path: location.pathname, h1: document.querySelector('h1').textContent }));
  record('T-06', 'Language switch RU→KK on Education keeps the same page', s.lang === 'kk' && s.path === '/education.php' && s.h1 === 'Білім', JSON.stringify(s));

  // ---------- T-07: remembered language (cookie) ----------
  await page.goto(`${BASE}/plans.php`, { waitUntil: 'networkidle0' });
  s = await page.evaluate(() => document.documentElement.lang);
  record('T-07', 'Chosen language is remembered when opening a page without ?lang', s === 'kk', `lang=${s}`);

  // ---------- T-08: navigation links + aria-current on every page ----------
  let navProblems = [];
  for (const p of PAGES) {
    await page.goto(`${BASE}${p}?lang=en`, { waitUntil: 'networkidle0' });
    const n = await page.evaluate(() => ({
      links: Array.from(document.querySelectorAll('#site-nav a')).map((a) => a.getAttribute('href')),
      current: Array.from(document.querySelectorAll('#site-nav a[aria-current="page"]')).length,
    }));
    if (n.links.length !== 7 || n.current !== 1) navProblems.push(`${p}: ${JSON.stringify(n)}`);
    for (const href of n.links) {
      const r = await page.evaluate(async (h) => (await fetch(h)).status, href);
      if (r !== 200) navProblems.push(`${href} → ${r}`);
    }
  }
  record('T-08', 'Navigation: 7 working links on every page, exactly one aria-current', !navProblems.length, navProblems.join(' | '));

  // ---------- T-09: mobile menu ----------
  await page.setViewport(VIEWPORTS.mobile);
  await page.goto(`${BASE}/?lang=ru`, { waitUntil: 'networkidle0' });
  const before = await page.$eval('#site-nav', (n) => getComputedStyle(n).display);
  await page.click('.menu-toggle');
  const after = await page.$eval('#site-nav', (n) => getComputedStyle(n).display);
  const expanded = await page.$eval('.menu-toggle', (b) => b.getAttribute('aria-expanded'));
  await page.screenshot({ path: path.join(SHOTS, `${PREFIX}-mobile-menu-open-ru.png`) });
  await page.keyboard.press('Escape');
  const closed = await page.$eval('.menu-toggle', (b) => b.getAttribute('aria-expanded'));
  record('T-09', 'Mobile menu opens/closes, aria-expanded updates, Escape closes', before === 'none' && after === 'block' && expanded === 'true' && closed === 'false', `${before}→${after}, expanded=${expanded}, afterEsc=${closed}`);

  // ---------- T-10: keyboard — skip link first, visible focus ----------
  await page.setViewport(VIEWPORTS.desktop);
  await page.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle0' });
  await page.keyboard.press('Tab');
  const f = await page.evaluate(() => {
    const a = document.activeElement;
    const cs = getComputedStyle(a);
    return { cls: a.className, text: a.textContent.trim(), outline: cs.outlineStyle + ' ' + cs.outlineWidth, top: a.getBoundingClientRect().top };
  });
  record('T-10', 'First Tab focuses visible "Skip to content" link', f.cls === 'skip-link' && f.top >= 0, JSON.stringify(f));
  await page.keyboard.press('Tab');
  const f2 = await page.evaluate(() => getComputedStyle(document.activeElement).outlineStyle);
  record('T-11', 'Focused links show a visible focus outline (:focus-visible)', f2 !== 'none', `outline-style=${f2}`);

  // ---------- T-12..T-14: contact form ----------
  // T-12: JS validation, translated messages
  await page.goto(`${BASE}/contact.php?lang=kk`, { waitUntil: 'networkidle0' });
  await page.click('form.form button[type="submit"]');
  const jsErr = await page.evaluate(() => ({
    name: document.getElementById('name-error').textContent,
    invalid: document.getElementById('name').getAttribute('aria-invalid'),
    focused: document.activeElement.id,
  }));
  record('T-12', 'Empty form (JS on, kk): Kazakh error shown, aria-invalid, focus on first field', jsErr.name === 'Атыңызды енгізіңіз.' && jsErr.invalid === 'true' && jsErr.focused === 'name', JSON.stringify(jsErr));

  // T-13: server-side validation with JS disabled, input kept
  await page.setJavaScriptEnabled(false);
  await page.goto(`${BASE}/contact.php?lang=ru`, { waitUntil: 'networkidle0' });
  await page.type('#name', 'Тест');
  await page.type('#email', 'not-an-email');
  await page.type('#message', 'коротко');
  await Promise.all([page.waitForNavigation(), page.click('form.form button[type="submit"]')]);
  const srv = await page.evaluate(() => ({
    summary: !!document.querySelector('.notice--error'),
    email: document.getElementById('email-error').textContent,
    msg: document.getElementById('message-error').textContent,
    kept: document.getElementById('name').value,
  }));
  record('T-13', 'Server validation without JS (ru): errors in Russian, input kept', srv.summary && srv.email.startsWith('Введите корректный') && srv.msg.startsWith('Сообщение должно') && srv.kept === 'Тест', JSON.stringify(srv));
  await page.screenshot({ path: path.join(SHOTS, `${PREFIX}-form-errors-ru.png`), fullPage: true });

  // T-14: XSS attempt is escaped, valid submit → mailto
  await page.goto(`${BASE}/contact.php?lang=en`, { waitUntil: 'networkidle0' });
  await page.type('#name', '<script>alert(1)</script>');
  await page.type('#email', 'bad');
  await page.type('#message', '"><img src=x onerror=alert(1)>');
  await Promise.all([page.waitForNavigation(), page.click('form.form button[type="submit"]')]);
  const xss = await page.evaluate(() => ({
    scripts: document.querySelectorAll('main script').length,
    imgs: document.querySelectorAll('main img[src="x"]').length,
    nameVal: document.getElementById('name').value,
  }));
  record('T-14', 'XSS payloads are escaped (rendered as text, not HTML)', xss.scripts === 0 && xss.imgs === 0 && xss.nameVal === '<script>alert(1)</script>', JSON.stringify(xss));

  await page.goto(`${BASE}/contact.php?lang=en`, { waitUntil: 'networkidle0' });
  await page.type('#name', 'Test Person');
  await page.type('#email', 'test@example.com');
  await page.type('#message', 'Hello Arsen, this is a test message.');
  await Promise.all([page.waitForNavigation(), page.click('form.form button[type="submit"]')]);
  const ok = await page.evaluate(() => {
    const a = document.querySelector('.notice--success a.button');
    return a ? a.getAttribute('href') : null;
  });
  record('T-15', 'Valid submission shows success and a mailto: draft to the owner', !!ok && ok.startsWith('mailto:abilmazinarsen@gmail.com?subject='), ok && ok.slice(0, 80));

  // T-16: CSRF — POST without token is rejected
  const csrf = await page.evaluate(async () => {
    const body = new URLSearchParams({ name: 'Bot', email: 'bot@example.com', message: 'no token here at all' });
    const r = await fetch('/contact.php?lang=en', { method: 'POST', body });
    const t = await r.text();
    return t.includes('The form has expired') && !t.includes('notice--success');
  });
  record('T-16', 'POST without CSRF token is rejected', csrf, '');
  await page.setJavaScriptEnabled(true);

  // ---------- T-17: 404 + internal folders ----------
  const r404 = await page.goto(`${BASE}/404.php?lang=ru`, { waitUntil: 'networkidle0' });
  const h1 = await page.$eval('h1', (h) => h.textContent);
  const inc = await page.evaluate(async () => [(await fetch('/inc/bootstrap.php')).status, (await fetch('/lang/kk.php')).status]);
  const raw404 = await r404.text();
  const ok404 = /<\/html>\s*$/.test(raw404) && !/Fatal error|Parse error/.test(raw404);
  record('T-17', '404 page returns 404 with translated text and complete HTML; inc/ and lang/ not accessible', r404.status() === 404 && h1 === 'Страница не найдена' && ok404 && inc.every((x) => x === 404), `status=${r404.status()} h1=${h1} complete=${ok404} internal=${inc}`);

  // ---------- T-18: security headers ----------
  const resp = await page.goto(`${BASE}/?lang=en`, { waitUntil: 'networkidle0' });
  const h = resp.headers();
  const hdrOk = h['content-security-policy'] && h['x-content-type-options'] === 'nosniff' && h['referrer-policy'];
  record('T-18', 'Security headers present (CSP, nosniff, Referrer-Policy)', !!hdrOk, `csp=${!!h['content-security-policy']}`);

  // ---------- T-19: page weight ----------
  const weights = [];
  for (const p of PAGES) {
    const p2 = await browser.newPage();
    let bytes = 0;
    p2.on('response', async (r) => { try { bytes += (await r.buffer()).length; } catch (e) { /* ignore */ } });
    await p2.setViewport(VIEWPORTS.desktop);
    await p2.goto(`${BASE}${p}?lang=kk`, { waitUntil: 'networkidle0' });
    await scrollThrough(p2);
    await new Promise((r) => setTimeout(r, 300));
    weights.push(`${p}=${Math.round(bytes / 1024)}KB`);
    if (bytes > 1024 * 1024) weights.push('OVER LIMIT');
    await p2.close();
  }
  record('T-19', 'Each page ≤ 1 MB total transfer', !weights.includes('OVER LIMIT'), weights.join(', '));
  record('T-20', 'Complete HTML without PHP errors; footer privacy link in the current language on every page (AC-13)', !phpErrors.length, [...new Set(phpErrors)].join(' | '));

  await browser.close();
  fs.writeFileSync(path.join(OUT, `e2e-results-${PREFIX}.json`), JSON.stringify({ base: BASE, date: new Date().toISOString(), results }, null, 2));
  const failed = results.filter((r) => !r.pass).length;
  console.log(`\n${results.length - failed}/${results.length} passed`);
  process.exit(failed ? 1 : 0);
})().catch((e) => { console.error(e); process.exit(2); });
