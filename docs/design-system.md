---
name: "LessungCoffee POS"
description: "Warm, high-clarity point-of-sale design system for LessungCoffee, pairing deep botanical forest green and terracotta caramel with oat-cream surfaces."
---

## Overview

LessungCoffee POS is a modern Indonesian coffee shop and eatery point-of-sale system built around Jakob Nielsen's 10 Usability Heuristics and Design Thinking principles. The visual direction pairs a calm, grounded **Corporate / Modern** structure with warm artisanal hospitality: deep roastery forest green anchors primary actions and navigation, terracotta caramel highlights active orders and accents, and warm oat-cream surfaces keep long cashier shifts comfortable on the eyes.

## Colors

The palette replaces harsh unstyled grays and neon primaries with an appetizing specialty-coffee spectrum. Light mode is the primary operating polarity for bright cafe counters, while dark mode tokens support low-light evening shifts.

- **Primary:** Deep Roastery Forest (`#153528`) with `#FFFFFF` text for primary actions, active navigation, and checkout CTAs.
- **Secondary:** Warm Terracotta (`#994626`) for secondary highlights, order badges, and category emphasis.
- **Tertiary:** Golden Crema (`#452A00` / `#E6A855`) for analytics accents and loyalty/bestseller highlights.
- **Surfaces:** Warm Oat Cream (`#FFF8F5` base, `#FFFFFF` elevated cards, `#FEF1E9` sidebar and nested panels) for effortless visual grouping without heavy borders.
- **Status:** Semantic `success`, `warning`, and `error` tokens are reserved strictly for order statuses, shift indicators, and validation feedback.

```yaml
colors:
  success: "#1E6B43"
  on-success: "#FFFFFF"
  success-container: "#D5F5E3"
  on-success-container: "#0B3D22"
  warning: "#9A5B00"
  on-warning: "#FFFFFF"
  warning-container: "#FFE8C2"
  on-warning-container: "#4D2C00"
  light:
    primary: "#153528"
    on-primary: "#FFFFFF"
    primary-container: "#2C4C3E"
    on-primary-container: "#C7EBD8"
    secondary: "#994626"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFDBCF"
    on-secondary-container: "#5C1A00"
    tertiary: "#643F00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFDDB7"
    on-tertiary-container: "#462A00"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD5"
    on-error-container: "#930009"
    background: "#FFF8F5"
    on-background: "#201A16"
    surface: "#FFF8F5"
    surface-dim: "#E4D8D0"
    surface-bright: "#FFF8F5"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#FEF1E9"
    surface-container: "#F8EBE4"
    surface-container-high: "#F3E6DE"
    surface-container-highest: "#EDE0D8"
    on-surface: "#201A16"
    surface-variant: "#DDE4DE"
    on-surface-variant: "#414844"
    outline: "#727974"
    outline-variant: "#D0C4BD"
    inverse-surface: "#362F2A"
    inverse-on-surface: "#FBEEE6"
    inverse-primary: "#ABCFBC"
  dark:
    primary: "#ABCFBC"
    on-primary: "#163629"
    primary-container: "#2C4C3E"
    on-primary-container: "#C7EBD8"
    secondary: "#FFB59B"
    on-secondary: "#5C1A00"
    secondary-container: "#7E3113"
    on-secondary-container: "#FFDBCF"
    tertiary: "#FBBA65"
    on-tertiary: "#462A00"
    tertiary-container: "#633E00"
    on-tertiary-container: "#FFDDB7"
    error: "#FFB4AB"
    on-error: "#690004"
    error-container: "#930009"
    on-error-container: "#FFDAD5"
    background: "#18120E"
    on-background: "#EDE0D8"
    surface: "#18120E"
    surface-dim: "#18120E"
    surface-bright: "#3F3833"
    surface-container-lowest: "#120D09"
    surface-container-low: "#201A16"
    surface-container: "#251E1A"
    surface-container-high: "#2F2924"
    surface-container-highest: "#3B332E"
    on-surface: "#EDE0D8"
    surface-variant: "#414844"
    on-surface-variant: "#C1C8C2"
    outline: "#8B928D"
    outline-variant: "#414844"
    inverse-surface: "#EDE0D8"
    inverse-on-surface: "#362F2A"
    inverse-primary: "#456556"
```

## Typography

**Alata** brings geometric warmth and unmistakable character to brand marks, page titles, and KPI figures. **Instrument Sans** handles all POS controls, menu descriptions, and form labels with high legibility at a glance. **Spline Sans Mono** renders order IDs (`#ORD-2041`), timestamps, and tabular receipt figures.

```yaml
typography:
  display-lg:
    fontFamily: "Alata"
    fontSize: 40px
    fontWeight: 400
    lineHeight: 48px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Alata"
    fontSize: 28px
    fontWeight: 400
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Alata"
    fontSize: 28px
    fontWeight: 400
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Alata"
    fontSize: 22px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Instrument Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 22px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

The application uses a persistent **Left Sidebar + Fluid Main Workspace** shell on desktop (`1280px+`) and tablet landscape, collapsing cleanly to a responsive single-column flow on smaller viewports. All spacing follows a strict **4px / 8px base grid** so cards, form rows, and POS order panels align cleanly.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 40px
  page-margin: 24px
```

## Elevation & Depth

Hierarchy relies on **tonal surface layering** paired with **subtle hairline outlines** (`outline-variant`) rather than heavy drop shadows. Elevated cards sit on `surface-container-lowest` (`#FFFFFF`) over a warm `surface` (`#FFF8F5`) canvas, while the persistent sidebar and cart summary panels use `surface-container-low` (`#FEF1E9`) to separate navigation and active transactions effortlessly.

## Shapes

Friendly, approachable corner radii soften high-frequency POS touch targets: `md` (`12px`) for buttons, inputs, and list rows; `lg` (`16px`) for menu, KPI, and history cards; `xl` (`24px`) for the login card and modal sheets; and `full` (`9999px`) for category filter chips and status pills.

```yaml
rounded:
  sm: 6px
  DEFAULT: 10px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp and responsive for rapid cashier taps. Button presses and filter chip selections respond within `120ms`, while panels and drawers decelerate smoothly over `220ms`. Respect `prefers-reduced-motion` and animate only `transform`, `opacity`, and color properties.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Warm, clear, and operational in natural Indonesian (e.g., *"Tambah ke Pesanan"*, *"Detail Struk"*, *"Shift Pagi Aktif"*).
- **Capitalisation:** Title Case for navigation items, headings, and primary buttons; Sentence case for helper text, descriptions, and empty states.
- **Numbers & Currency:** Indonesian Rupiah formatted consistently as `Rp 25.000` with `tabular-nums`, and dates as `29 Nov 2026 • 19:00 WIB`.
- **Error & Empty States:** Always explain what happened and offer a direct recovery action (e.g., *"Pilih metode pembayaran terlebih dahulu sebelum memproses pesanan."*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Chip** → `@components/chip.html` — `chip-action`, `chip-input`, `chip-with-icon`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Toggle** → `@components/toggle.html` — `toggle-standard`, `toggle-label`, `toggle-description`
