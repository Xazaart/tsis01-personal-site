---
version: 1.0
name: personal-site-design
description: >
  A restrained, text-first design system for a trilingual (kk / ru / en) student
  portfolio. White canvas, warm-gray ink, a single deep-teal accent, one humanist
  sans typeface (Inter) with full Kazakh Cyrillic coverage, 8px-rounded controls,
  12px-rounded cards, hairline borders instead of heavy shadows. Reading comfort
  and clarity come before decoration.

colors:
  accent: "#0f766e"          # links, primary button, focus ring, active nav item
  accent-pressed: "#0b5c56"  # hover / active state of accent elements
  accent-tint: "#e6f2f1"     # subtle highlight background (active nav, badges)
  on-accent: "#ffffff"
  canvas: "#ffffff"          # page background
  surface: "#f6f5f4"         # cards, sidebar on mobile, code/quote blocks
  surface-soft: "#fafaf9"    # alternating section band
  hairline: "#e5e3df"        # 1px borders, dividers
  hairline-strong: "#c8c4be" # input borders
  ink: "#1a1a1a"             # headings
  body: "#37352f"            # running text
  muted: "#5d5b54"           # secondary text, captions, metadata
  subtle: "#787671"          # only for large text or non-essential decoration
  error: "#c92a2a"
  success: "#1a7f37"

typography:
  fontFamily: "Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif"
  display:   { fontSize: 40px, fontWeight: 650, lineHeight: 1.1,  letterSpacing: -0.8px }
  heading-1: { fontSize: 32px, fontWeight: 650, lineHeight: 1.15, letterSpacing: -0.5px }
  heading-2: { fontSize: 24px, fontWeight: 600, lineHeight: 1.25, letterSpacing: -0.3px }
  heading-3: { fontSize: 18px, fontWeight: 600, lineHeight: 1.4 }
  subtitle:  { fontSize: 18px, fontWeight: 400, lineHeight: 1.55 }
  body:      { fontSize: 16px, fontWeight: 400, lineHeight: 1.65 }
  body-sm:   { fontSize: 14px, fontWeight: 400, lineHeight: 1.55 }
  caption:   { fontSize: 13px, fontWeight: 500, lineHeight: 1.4 }
  label-uppercase: { fontSize: 12px, fontWeight: 600, lineHeight: 1.4, letterSpacing: 0.8px }
  button:    { fontSize: 15px, fontWeight: 500, lineHeight: 1.2 }

spacing: { xxs: 4px, xs: 8px, sm: 12px, md: 16px, lg: 24px, xl: 32px, xxl: 48px, section: 64px }

rounded: { sm: 6px, md: 8px, lg: 12px, full: 9999px }

breakpoints:
  mobile: "< 640px"
  tablet: "640px – 1023px"
  desktop: ">= 1024px"

motion:
  duration-fast: 150ms
  duration-base: 300ms
  easing: "cubic-bezier(0.2, 0.0, 0.0, 1)"
  reduced-motion: "all transitions and reveal animations are disabled"
---

# DESIGN.md — personal portfolio

## 1. Overview

The site is a calm, text-first personal page. It should read like a well-typeset
document, not like a product landing page. Visual interest comes from
typography, generous whitespace, three personal photographs and a single
accent colour. Everything else stays neutral.

**Key characteristics**
- White canvas, warm-gray ink, one deep-teal accent (`accent` #0f766e).
- One typeface — Inter (self-hosted, Latin + Cyrillic + Cyrillic Extended, so
  all Kazakh letters ә ғ қ ң ө ұ ү һ і render in the same font).
- Desktop: fixed left sidebar (photo, name, one-line role, navigation, language
  switcher, social links) + a single readable content column on the right.
- Mobile: compact top bar (name + menu button + language switcher); the menu
  opens as a full-width panel.
- Hairline borders and colour blocks for structure; shadows are rare and soft.
- Motion is subtle (fade/slide-up on scroll) and fully disabled for users who
  ask for reduced motion.

## 2. Colours

| Token | Hex | Use | Contrast on `canvas` |
|---|---|---|---|
| `ink` | #1a1a1a | headings | 17.4 : 1 (AAA) |
| `body` | #37352f | running text | 12.3 : 1 (AAA) |
| `muted` | #5d5b54 | captions, metadata, secondary text | 6.8 : 1 (AA) — 6.2 : 1 on `surface` |
| `subtle` | #787671 | large text / decoration only | 4.5 : 1 (AA, borderline — never for small body text) |
| `accent` | #0f766e | links, primary button, focus ring | 5.5 : 1 (AA); 5.0 : 1 on `surface`; 4.8 : 1 on `accent-tint` |
| `accent-pressed` | #0b5c56 | hover / active | 7.8 : 1 |
| `on-accent` | #ffffff | text on accent button | 5.5 : 1 (AA) |
| `error` | #c92a2a | validation messages | 5.5 : 1 (AA) |
| `success` | #1a7f37 | success messages | 5.1 : 1 (AA) |

Rules
- Body text never goes below **4.5 : 1** (WCAG 2.2 AA). Large text (≥ 24px or
  ≥ 19px bold) may go to 3 : 1, but we do not rely on that.
- The accent is scarce: links, one primary button per view, the active nav
  item, focus rings. No accent-coloured backgrounds for whole sections.
- Colour is never the only signal: links are underlined in running text,
  errors carry an icon/text prefix, the active nav item also gets
  `aria-current="page"` and a left bar.

## 3. Typography

Inter for everything (headings, body, UI). Weight does the hierarchy work:
600–650 for headings, 400 for body, 500 for labels and buttons.

| Token | Size (desktop → mobile) | Weight | Line height | Use |
|---|---|---|---|---|
| `display` | 40px → 30px | 650 | 1.1 | Name / page hero |
| `heading-1` | 32px → 26px | 650 | 1.15 | Page titles |
| `heading-2` | 24px → 21px | 600 | 1.25 | Section titles |
| `heading-3` | 18px | 600 | 1.4 | Card titles, subject names |
| `subtitle` | 18px → 17px | 400 | 1.55 | Lead paragraph |
| `body` | 16px | 400 | 1.65 | Running text |
| `body-sm` | 14px | 400 | 1.55 | Footer, fine print |
| `caption` | 13px | 500 | 1.4 | Photo captions, dates |
| `label-uppercase` | 12px | 600 | 1.4, +0.8px | Section eyebrows |

Principles
- Measure (line length) for running text: **60–75 characters** (`max-width: 68ch`).
- Kazakh and Russian words are long — headings must wrap gracefully
  (`overflow-wrap: anywhere` on headings, `hyphens: auto` with the correct
  `lang` attribute).
- Root font size stays 100% (16px) so the user's browser zoom / font-size
  settings work; all sizes in `rem`.

## 4. Layout

- Base unit 4px; tokens `xxs` 4 → `section` 64.
- **Desktop (≥ 1024px):** two-column grid — sidebar `280px` fixed/sticky,
  content column max `720px`, outer gutter 48px, max page width ~1120px.
- **Tablet (640–1023px):** sidebar collapses into a top header with horizontal
  navigation; single content column with 32px gutters.
- **Mobile (< 640px):** top bar 56px tall with name, language switcher and a
  menu button (`aria-expanded`); navigation opens as a full-width panel;
  gutters 20px; card grids become 1-up.
- Section spacing: 64px desktop, 48px mobile.
- Cards in a grid: 2-up on tablet/desktop, 1-up on mobile.

## 5. Elevation & shapes

| Level | Treatment | Use |
|---|---|---|
| 0 | flat, `hairline` 1px border | cards, inputs, dividers |
| 1 | `0 1px 2px rgba(15,15,15,.04)` | hovered card |
| 2 | `0 8px 24px -8px rgba(15,15,15,.16)` | photos, open mobile menu |

Radius: `sm` 6px (badges), `md` 8px (buttons, inputs), `lg` 12px (cards,
photos), `full` (avatar, pill language switcher).

## 6. Components

**Sidebar / header** — avatar (circle, 112px desktop / 40px mobile), name in
`heading-2`, one-line role in `muted`, vertical nav list, language switcher,
row of text social links.

**Navigation link** — `body` 15px/500, `body` colour; hover → `accent`;
active → `accent` text + 3px left bar in `accent` + `aria-current="page"`.

**Language switcher** — segmented control with three items `ҚАЗ · РУС · ENG`,
each a real link to the same page in the other language (works without JS).
Active item: `accent-tint` background, `accent` text, `aria-current="true"`,
`lang`/`hreflang` attributes set on each item.

**Primary button** — `accent` background, `on-accent` text, 8px radius,
padding 12px × 20px, min height 44px; hover/active → `accent-pressed`.

**Secondary button** — transparent, `hairline-strong` 1px border, `ink` text.

**Card** — `canvas` background, `hairline` border, `lg` radius, 24px padding;
title `heading-3`, text `body`/`body-sm`.

**Timeline item** (education) — date column in `caption`/`muted`, content
column with `heading-3` + text, 1px `hairline` vertical rule.

**Figure** — image with `lg` radius, level-2 shadow, `caption` below in
`muted`. Every image has meaningful `alt` text (translated).

**Form field** — label above input (never placeholder-only), input 44px min
height, `hairline-strong` border, `md` radius; focus → 2px `accent` ring;
invalid → `error` border + message below with `aria-describedby` and
`aria-invalid="true"`; errors are announced via a polite live region.

**Footer** — `body-sm`, `muted`, privacy statement link, last-updated date.

## 7. Interaction states & accessibility

- **`:focus-visible`** on every interactive element: `outline: 2px solid
  accent; outline-offset: 3px; border-radius: inherit`. Never remove focus
  outlines without this replacement.
- **Skip link** "Skip to content" (translated) as the first focusable element.
- Touch targets ≥ 44 × 44px (nav items, buttons, language switcher, menu button).
- Hover is an enhancement only — every state is reachable by keyboard.
- `<html lang="kk|ru|en">` matches the current language; UTF-8 everywhere.

## 8. Motion

- Reveal-on-scroll: elements fade in and move up 12px, `duration-base`,
  `easing`, triggered once by IntersectionObserver.
- Hover transitions: colour/background only, `duration-fast`.
- **`@media (prefers-reduced-motion: reduce)`**: all transitions and
  animations are set to `none`/`0.01ms`, reveal elements are shown
  immediately, smooth scrolling is disabled.
- Without JavaScript all content is visible (reveal classes are only added
  by the script).

## 9. Responsive checklist

| Breakpoint | Must hold |
|---|---|
| < 640px | no horizontal scroll at 320px width; menu button works; images scale to 100% width; language switcher visible without opening the menu |
| 640–1023px | horizontal nav fits on one or two lines; cards 2-up |
| ≥ 1024px | sticky sidebar; content column ≤ 720px |

## 10. Do / Don't

**Do**
- Keep one accent colour and use it sparingly.
- Keep page structure identical across kk / ru / en so visitors don't get lost.
- Use real photos with honest captions and translated alt text.

**Don't**
- Don't add a second accent colour, gradients or decorative illustrations.
- Don't use placeholder-only labels, icon-only buttons without `aria-label`,
  or text below 4.5 : 1 contrast.
- Don't load fonts or scripts from third-party CDNs (privacy + performance).
