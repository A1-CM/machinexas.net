---
name: "machinexas.net — Cool Teal & Mist"
description: "An editorial, plainspoken financial design system pairing crisp cerulean and deep teal with warm serif headlines and flat, structured surfaces."
---

## Overview

The **machinexas.net** design system is built for individuals and households learning to budget, plan, and understand their money through conversational AI. It pairs **Editorial Modernism** with a **Plainspoken Household Coach** voice: calm, transparent, and free of intimidating financial jargon.

Instead of flashy dark-mode trading terminals or generic purple AI gradients, the system uses a sunlit, cool-mist canvas (`#F6FAFB`) anchored by trustworthy cerulean (`#005284`) and calm teal (`#006A61`). Warm **Fraunces** serif headlines lend human warmth and editorial authority, while **Plus Jakarta Sans** keeps controls, chat messages, and form labels effortless to scan, and **IBM Plex Mono** locks every dollar figure and percentage to crisp tabular alignment.

## Colors

The palette uses a Cool Teal & Mist foundation: a crisp `#F6FAFB` canvas, deep cerulean `#005284` for primary actions, and rich teal `#006A61` for secondary highlights and financial growth indicators.

- **Primary (`#005284`):** Anchors primary CTAs, active navigation states, and key interactive controls.
- **Secondary (`#006A61`):** Signals positive financial progress, savings milestones, and AI coaching insights.
- **Surfaces:** Tiered cool-mist neutrals (`#FFFFFF` cards on `#F6FAFB` ground, with `#F0F4F5` and `#EAEFF0` containers) create clear visual hierarchy without heavy drop shadows.

```yaml
colors:
  accent: "#0D9488"
  success: "#0D7A5F"
  on-success: "#FFFFFF"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  light:
    primary: "#005284"
    on-primary: "#FFFFFF"
    primary-container: "#0E6BA8"
    on-primary-container: "#D5E8FF"
    secondary: "#006A61"
    on-secondary: "#FFFFFF"
    secondary-container: "#86F2E4"
    on-secondary-container: "#006F66"
    tertiary: "#774100"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#9A5600"
    on-tertiary-container: "#FFE1CA"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F6FAFB"
    on-background: "#181C1D"
    surface: "#F6FAFB"
    surface-dim: "#D6DBDC"
    surface-bright: "#F6FAFB"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F0F4F5"
    surface-container: "#EAEFF0"
    surface-container-high: "#E5E9EA"
    surface-container-highest: "#DFE3E4"
    on-surface: "#181C1D"
    surface-variant: "#DCE3EE"
    on-surface-variant: "#404750"
    outline: "#717881"
    outline-variant: "#C0C7D1"
    inverse-surface: "#2C3132"
    inverse-on-surface: "#EDF1F2"
    inverse-primary: "#99CBFF"
  dark:
    primary: "#99CBFF"
    on-primary: "#003354"
    primary-container: "#0E6BA8"
    on-primary-container: "#D5E8FF"
    secondary: "#6BD8CB"
    on-secondary: "#003732"
    secondary-container: "#29A195"
    on-secondary-container: "#001D1A"
    tertiary: "#FFB877"
    on-tertiary: "#4B2700"
    tertiary-container: "#9A5600"
    on-tertiary-container: "#FFE1CA"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0F1415"
    on-background: "#DFE3E4"
    surface: "#0F1415"
    surface-dim: "#0F1415"
    surface-bright: "#353A3B"
    surface-container-lowest: "#0A0F10"
    surface-container-low: "#181C1D"
    surface-container: "#1C2021"
    surface-container-high: "#262B2C"
    surface-container-highest: "#313637"
    on-surface: "#DFE3E4"
    surface-variant: "#404750"
    on-surface-variant: "#C0C7D1"
    outline: "#8A919B"
    outline-variant: "#404750"
    inverse-surface: "#DFE3E4"
    inverse-on-surface: "#2C3132"
    inverse-primary: "#00629D"
```

## Typography

A three-family editorial hierarchy: **Fraunces** brings warmth and human character to display and section headlines; **Plus Jakarta Sans** handles all UI copy, chat messages, and form controls with crisp legibility; **IBM Plex Mono** formats currency, percentages, and budget figures with `tabular-nums`.

```yaml
typography:
  display-lg:
    fontFamily: "Fraunces"
    fontSize: 52px
    fontWeight: 600
    lineHeight: 60px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Fraunces"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Fraunces"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 44px
    letterSpacing: -0.4px
  headline-lg-mobile:
    fontFamily: "Fraunces"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Fraunces"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.2px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-lg:
    fontFamily: "IBM Plex Mono"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: -0.3px
  mono-md:
    fontFamily: "IBM Plex Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

The landing page uses a **Fixed-Max-Width Grid** (`max-w-[1200px]`, 12 columns) with generous vertical breathing room (`64px–80px` section padding). The AI application dashboard uses a **Fluid Workspace Shell** with a fixed `240px` left navigation rail, a central conversational AI stream, and a right-hand live budget summary column. All spacing follows a strict `8px` base scale (with a `4px` micro-step).

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

**Crisp Editorial (Flat + Structural Borders):** Surfaces rely on tonal contrast (`surface-container-lowest` `#FFFFFF` cards resting on `surface` `#F6FAFB` or `surface-container-low` `#F0F4F5`) paired with crisp `1px` structural borders (`outline-variant` `#C0C7D1`). Heavy drop shadows are avoided; only floating popovers or featured pricing cards use a subtle `1px` primary-tinted border.

## Shapes

Crisp Editorial geometry keeps corners restrained and purposeful: `6px` (`DEFAULT`) for buttons and inputs, `8px` (`md`) for standard cards and chat bubbles, `12px` (`lg`) for feature panels, and `9999px` (`full`) for status pills and avatar frames.

```yaml
rounded:
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Motion is crisp and understated. Button hover and focus transitions land in `120ms` (`ease-out`), while drawers, modals, and AI chat responses enter smoothly in `220ms` (`cubic-bezier(0.2, 0, 0, 1)`). Nothing loops or bounces decoratively, and all animations respect `prefers-reduced-motion`.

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

- **Tone:** Plainspoken Household Coach — warm, practical, encouraging, and jargon-free. Explain concepts like emergency funds, 50/30/20 splits, or grocery inflation in everyday terms.
- **Capitalisation:** Sentence case for headings, buttons, and labels.
- **Action labels:** Verb-led and outcome-focused (`Start free budget`, `Ask about groceries`, `Send message`, `Open AI workspace`).
- **Numbers:** Always use `tabular-nums` with consistent currency formatting (`$2,450.00` or `$620 / mo`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
