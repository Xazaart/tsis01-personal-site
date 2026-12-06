---
version: 2.0
name: personal-site-design
description: >
  "Autumn shell" — a dark, warm design system for a trilingual (kk / ru / en)
  student portfolio. Layout ideas come from two awesome-design-md entries:
  the dark app shell with rounded panels and pill controls ("spotify") and the
  masonry card grid with 16/32px radii ("pinterest"). Their brand colours,
  logos and proprietary fonts are NOT used: the palette is autumn (espresso
  browns, pumpkin orange, dark forest green, warm greys, warm white) and the
  typeface is Inter with full Kazakh Cyrillic coverage.

colors:
  void: "#0f0d0b"            # page background behind the panels
  panel: "#1b1713"           # sidebar + main panel
  card: "#262019"            # cards, contact tiles, form panel
  card-hover: "#30281f"
  input: "#14110e"           # input fields
  hairline: "#3a3129"        # dividers
  hairline-strong: "#5a4c3f" # input / outline-button borders
  ink: "#faf5ee"             # headings, active items
  body: "#ddd3c6"            # running text
  muted: "#b3a696"           # captions, metadata, inactive nav
  accent: "#e8833a"          # pumpkin — primary button, active-nav dot, timeline dots
  on-accent: "#1a120b"       # text on accent / on ink chips
  link: "#f2a764"            # links and accent text, focus ring
  forest: "#2f5540"          # dark green bands and callouts (no links on it)
  moss: "#8fb27a"            # small decorative markers
  rust: "#b9562b"            # cover gradients
  chestnut: "#6b3f24"        # cover gradients, page tint
  amber: "#c9822b"           # cover gradients
  slate: "#4a4f52"           # cover gradients, 404 tint
  error: "#ff9e8a"
  error-bg: "#3a201b"
  success: "#9fd4a6"
  success-bg: "#1e3226"

typography:
  fontFamily: "Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif"
  display:   { fontSize: 56px, fontWeight: 700, lineHeight: 1.05, letterSpacing: -1.7px }
  heading-1: { fontSize: 56px, fontWeight: 700, lineHeight: 1.1,  letterSpacing: -1.4px }
  heading-2: { fontSize: 26px, fontWeight: 700, lineHeight: 1.25, letterSpacing: -0.4px }
  heading-3: { fontSize: 17px, fontWeight: 700, lineHeight: 1.35 }
  subtitle:  { fontSize: 18px, fontWeight: 400, lineHeight: 1.55 }
  body:      { fontSize: 16px, fontWeight: 400, lineHeight: 1.65 }
  body-sm:   { fontSize: 14px, fontWeight: 400, lineHeight: 1.55 }
  caption:   { fontSize: 13px, fontWeight: 700, lineHeight: 1.4 }
  label-uppercase: { fontSize: 12px, fontWeight: 700, lineHeight: 1.4, letterSpacing: 1.2px }
  button:    { fontSize: 15px, fontWeight: 700, lineHeight: 1.2, letterSpacing: 0.3px }

spacing: { xxs: 4px, xs: 8px, sm: 12px, md: 16px, lg: 24px, xl: 32px, xxl: 48px, section: 64px }

rounded: { sm: 8px, md: 16px, lg: 32px, full: 9999px }

breakpoints:
  mobile: "< 640px"
  tablet: "640px – 1023px"
  desktop: ">= 1024px"

motion:
  duration-fast: 150ms
  duration-base: 300ms
  easing: "cubic-bezier(0.2, 0.0, 0.0, 1)"
  reduced-motion: "all transitions, hover lifts and reveal animations are disabled"
---

# DESIGN.md — personal portfolio (v2 "Autumn shell")

## 1. Overview

The site feels like a warm, dark media app: content sits in rounded panels
on an almost-black espresso background, and colour comes from autumn
gradients and the owner's photos. Version 2 replaced the light, text-first
v1 (teal accent) after owner feedback on 06.12.2026: "the design did not
appeal; I want it to look like Pinterest or Spotify, in autumn colours
(brown, orange, dark green, grey, white, dark), but not in their original
colours".

**Key characteristics**
- **App shell (after "spotify"):** on desktop the sidebar and the main area
  are two separate rounded panels (`sm` 8px) on the `void` background, with
  an 8px gap. Every page header fades from a per-page autumn tint into the
  panel (green for Education, rust for Subjects, chestnut for Activities,
  slate for Projects, amber for Plans, olive for Contact).
- **Pills everywhere:** buttons, navigation items, language chips, menu
  button and profile links use `full` radius.
- **Masonry (after "pinterest"):** the Home section cards, the Subjects and
  the Skills lists flow in CSS columns (1 / 2 / 3), so cards of different
  heights interlock. Home cards carry decorative gradient "cover" tiles with
  a number (01–06) and different aspect ratios.
- **Shape vocabulary:** 16px (`md`) for cards, inputs and photos; 32px
  (`lg`) for the large hero/activity photos; pill for controls.
- One typeface — Inter (self-hosted, Latin + Cyrillic + Cyrillic Extended,
  so ә ғ қ ң ө ұ ү һ і render in the same font), weights 400 and 700 only.
- No brand assets of Spotify or Pinterest: not their green (#1ed760), red
  (#e60023), cream (#f6f6f3), near-black (#121212), logos or fonts.

## 2. Colours

Contrast measured with the WCAG 2.x relative-luminance formula during the
redesign and re-checked by axe-core in `tests/e2e.cjs` (0 violations).

| Token | Hex | Use | Contrast |
|---|---|---|---|
| `ink` | #faf5ee | headings, active items | 16.4 : 1 on `panel` |
| `body` | #ddd3c6 | running text | 12.1 : 1 on `panel`, 10.9 : 1 on `card` |
| `muted` | #b3a696 | captions, inactive nav, labels | 7.5 : 1 on `panel`, 6.1 : 1 on `card-hover` |
| `link` | #f2a764 | links, eyebrows, focus ring | 8.9 : 1 on `panel`, 8.1 : 1 on `card` |
| `accent` | #e8833a | primary button background | `on-accent` text on it 6.8 : 1 |
| `forest` | #2f5540 | bands, callout | `ink` 7.8 : 1, `body` 5.7 : 1 — **no links** (`link` only 4.2 : 1) |
| `error` | #ff9e8a | validation messages | 8.1 : 1 on `card`, 7.5 : 1 on `error-bg` |
| `success` | #9fd4a6 | success notice border | `ink` on `success-bg` > 12 : 1 |

Rules
- Body text never goes below **4.5 : 1**.
- Orange is for action and "you are here": primary button, active nav dot,
  timeline dots, links. Green, brown, amber and slate are for surfaces and
  decorative gradients.
- Colour is never the only signal: links are underlined in running text,
  the active nav item has `aria-current` + dot + background, errors have a
  "⚠" prefix and text.
- `color-scheme: dark` so native form controls and scrollbars match.

## 3. Typography

| Token | Size (desktop → mobile) | Weight | Use |
|---|---|---|---|
| `display` | 56px → 36px | 700 | Home hero title |
| `heading-1` | 56px → 36px | 700 | Page titles |
| `heading-2` | 26px → 22px | 700 | Section titles |
| `heading-3` | 17px | 700 | Card titles |
| `subtitle` | 18px → 17px | 400 | Lead paragraph |
| `body` | 16px | 400 | Running text |
| `body-sm` | 14px | 400 | Footer |
| `caption` | 13px | 700 | Photo captions, dates |
| `label-uppercase` | 12px | 700, +1.2px | Eyebrows, contact labels |

Measure for running text 60–75 characters (`max-width: 68ch`); headings wrap
with `hyphens: auto` and the correct `lang`; root font size 100%, sizes in `rem`.

## 4. Layout

- **Desktop (≥ 1024px):** `void` background, 8px outer padding; sidebar
  panel 300px (sticky, full height) + main panel; content max 64rem, side
  padding `clamp(2rem, 4vw, 4rem)`; hero is two columns (text + photo).
  Masonry: 3 columns.
- **Tablet (640–1023px):** sidebar becomes a top bar with horizontal pill
  navigation (active pill inverted: `ink` background); masonry 2 columns;
  contact tiles 2-up.
- **Mobile (< 640px):** sticky dark top bar with avatar, name and pill
  "Menu" button; language chips below; menu opens as a vertical pill list;
  masonry 1 column; cover tiles become low 3 : 1 banners.
- Section spacing 64px (tablet/desktop), 48px (mobile).

## 5. Elevation & shapes

| Level | Treatment | Use |
|---|---|---|
| 0 | flat surface colour, no border | cards, tiles, panels |
| 1 | `0 8px 24px rgba(0,0,0,.45)` | hovered card (+ lift 3px), cover tiles, callout |
| 2 | `0 16px 40px rgba(0,0,0,.5)` | photos |

Radius: `sm` 8px (panels), `md` 16px (cards, inputs, photos, notices),
`lg` 32px (hero + activity photos), `full` (buttons, chips, nav, avatar).
Cover tiles use 12px inside 16px cards.

## 6. Components

**Sidebar** — avatar 120px (40px mobile) with a 3px `accent` ring, name,
role in `muted`, language chips, pill navigation, profile pills at the bottom.

**Navigation item** — pill, 44px min height, `muted` 700; hover → `card`
background + `ink`; active → `card` background, `ink` text, 8px `accent`
dot, `aria-current="page"` (tablet: inverted `ink` pill).

**Language switcher** — three chips `ҚАЗ · РУС · ENG` (min 52 × 44px), real
links to the same page in the other language; active chip inverted (`ink`
background, `on-accent` text), `aria-current="true"`, `lang`/`hreflang` set.

**Primary button** — pill, `accent` background, `on-accent` 700 text,
48px min height, 12 × 28px padding; hover → lighter orange + scale 1.03.
**Secondary button** — transparent pill with `hairline-strong` border.

**Card** — `card` background, `md` radius, 24px padding, no border; hover →
`card-hover`; link cards lift 3px with level-1 shadow; whole card clickable
(stretched link), focus ring on the card (`:focus-within`).

**Cover card** (Home) — card with a decorative gradient tile
(`aria-hidden="true"`) showing a two-digit number; six autumn gradients
(forest→moss, rust→pumpkin, espresso→rust, slate→green, chestnut→amber,
olive→grey) and varied aspect ratios for the masonry rhythm.

**Timeline** (Education) — 2px `hairline` rule, 12px `accent` dots, each
entry in a `card` panel.

**Callout** (Plans) — `forest` gradient panel, `ink` bold text, no links.

**Contact tiles** — label in `label-uppercase`/`muted`, value bold link.

**Form** — inside a `card` panel; labels above inputs; inputs `input`
background, `hairline-strong` border, 16px radius, 48px min height; focus →
`ink` border + 3px `link` outline; invalid → 2px `error` border + message
with `aria-describedby`/`aria-invalid`.

**Privacy list** — each statement a `card` row with a `moss` dot.

**Footer** — part of the main panel, `body-sm`/`muted`, privacy link.

## 7. Interaction states & accessibility

- `:focus-visible`: 3px `link` outline, 3px offset, on every interactive
  element; never removed without a replacement.
- Skip link (pill, `accent`) is the first focusable element.
- Touch targets ≥ 44 × 44px — including the profile pills.
- Hover is only an enhancement; all states are keyboard-reachable.
- `<html lang>` matches the language; UTF-8 everywhere.
- Print stylesheet switches to black on white and hides decoration.

## 8. Motion

- Reveal-on-scroll: fade + 16px slide-up, `duration-base`, once.
- Hover: background/colour, card lift 3px, button scale 1.03 — `duration-fast`.
- `prefers-reduced-motion: reduce`: all of the above disabled; content
  visible immediately; smooth scrolling off.
- Without JavaScript all content is visible.

## 9. Responsive checklist

| Breakpoint | Must hold |
|---|---|
| < 640px | no horizontal scroll at 320px; menu button works; language chips visible without opening the menu; covers are low banners |
| 640–1023px | pill nav wraps to ≤ 2 lines; masonry 2 columns |
| ≥ 1024px | two panels; sticky sidebar; masonry 3 columns |

## 10. Do / Don't

**Do**
- Keep orange for actions and "current" markers; use greens/browns for surfaces.
- Let photos and gradients carry the colour; keep text on dark surfaces.
- Keep the page structure identical across kk / ru / en.

**Don't**
- Don't use Spotify or Pinterest brand colours, logos, fonts or names in the UI.
- Don't put links on `forest` surfaces (contrast 4.2 : 1).
- Don't use font weights other than 400/700 (only these are self-hosted).
- Don't load fonts or scripts from third-party CDNs.
