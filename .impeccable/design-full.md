---
name: Career-Path-Finding
description: ระบบค้นหาและพัฒนาเส้นทางอาชีพตามกรอบสมรรถนะ Bloom's Taxonomy
colors:
  primary: "#7c3aed"
  primary-hover: "#6d28d9"
  primary-light: "#ede9fe"
  secondary: "#f59e0b"
  secondary-hover: "#d97706"
  secondary-light: "#fef3c7"
  sidebar: "#18181b"
  sidebar-surface: "#27272a"
  sidebar-border: "#3f3f46"
  canvas: "#f8fafc"
  surface: "#ffffff"
  surface-hover: "#f1f5f9"
  border: "#e2e8f0"
  border-strong: "#cbd5e1"
  foreground: "#0f172a"
  muted: "#64748b"
  neon-mint: "#a7f3d0"
  neon-mint-text: "#065f46"
  neon-cyan: "#bae6fd"
  neon-cyan-text: "#075985"
  neon-lavender: "#ddd6fe"
  neon-lavender-text: "#5b21b6"
  neon-amber: "#fde68a"
  neon-amber-text: "#92400e"
  neon-rose: "#fecdd3"
  neon-rose-text: "#9f1239"
typography:
  display:
    fontFamily: "Prompt, 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.02em"
  headline:
    fontFamily: "Prompt, 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 700
    lineHeight: 1.25
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Prompt, 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1.4
    letterSpacing: "0em"
  body:
    fontFamily: "'Plus Jakarta Sans', Prompt, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.5
    letterSpacing: "0em"
  label:
    fontFamily: "'Plus Jakarta Sans', Prompt, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 600
    lineHeight: 1.3
    letterSpacing: "0.025em"
rounded:
  pill: "9999px"
  bento: "1.25rem"
  card: "1rem"
  field: "0.75rem"
  badge: "9999px"
spacing:
  xs: "0.25rem"
  sm: "0.5rem"
  md: "1rem"
  lg: "1.5rem"
  xl: "2rem"
components:
  button-primary:
    backgroundColor: "{colors.primary}"
    textColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "10px 24px"
  button-primary-hover:
    backgroundColor: "{colors.primary-hover}"
    textColor: "{colors.surface}"
    rounded: "{rounded.pill}"
    padding: "10px 24px"
  button-secondary:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.sidebar}"
    rounded: "{rounded.pill}"
    padding: "10px 24px"
  card-bento:
    backgroundColor: "{colors.surface}"
    rounded: "{rounded.bento}"
    padding: "24px"
  input-field:
    backgroundColor: "{colors.canvas}"
    rounded: "{rounded.field}"
    padding: "10px 14px"
---

# Design System: Career-Path-Finding

## Overview

**Creative North Star: "The Competency Arcade"**

Career-Path-Finding is designed as a Modern EdTech LMS with a Gamified Bento Grid architecture. The system transforms academic curriculum performance and verified co-curricular achievements into an engaging, visual leveling progression based on the Custom IT Competency Catalog rated by Bloom's Taxonomy (Levels 1–4: Remember, Understand, Apply, Analyze). Rather than treating skill measurement as bureaucratic compliance, the interface treats competency acquisition like leveling up an RPG character—rewarding progress with luminous pastel level badges, radial progress meters, and dynamic career-match milestones.

The visual atmosphere balances playful gamification with institutional rigor through a dual-surface model: a deep, quiet command sidebar (Dark Zinc `#18181B`) frames an expansive, glare-free light canvas (`#F8FAFC`). Complex data structures—multi-term grade trends, 2-track prerequisite roadmaps, and verification queues—are partitioned into bite-sized, high-contrast Bento modules that can be scanned in seconds.

**Confirmed Visual Anti-References:**
- **Dry Corporate LMS & Spreadsheets:** Strictly avoid drab hospital-blue data grids, lifeless gray administrative forms, and cramped tabular clutter that disengage students.
- **Childish Kindergarten Styling:** Avoid patronizing cartoonish artwork, squishy bubble typography, or infantile gamification that insults university undergraduates.
- **Crypto / Web3 Casino Glare:** Avoid illegible neon-on-black text, chaotic particle animations, or eye-straining glow overuse.

**Key Characteristics:**
- **Bento Box Grid Structure:** Modular, proportional containers organizing complex skill metrics into intuitive, digestible visual blocks.
- **Deep Frame + Luminous Canvas:** A disciplined Dark Zinc sidebar paired with a high-contrast, clean white/slate workspace.
- **Pill-Shaped Affordances:** Friendly, approachable capsule contours (`rounded-full`) across all primary interactive triggers and status tags.
- **Restrained Gamification Accents:** High-potency pastel accents reserved strictly for earned competencies, radar spikes, and critical alerts.

## Colors

The palette combines the intellectual energy of Electric Violet and the celebratory warmth of Trophy Amber against a calm, surgical neutral foundation, accented by five distinctive neon pastel gamification tokens.

### Primary
- **Electric Violet** (`#7C3AED`): The foundational brand color representing technology, vision, and core actions. Used for primary call-to-action buttons, active navigation markers, and prominent headers.
- **Electric Violet Hover** (`#6D28D9`): Darkened violet state for button hovers and pressed interactions.
- **Electric Violet Light** (`#EDE9FE`): Subtle tinted background for highlight badges, active card outlines, and contextual notices.

### Secondary
- **Trophy Amber** (`#F59E0B`): The achievement accent representing milestone completions, high Job Match percentages, and career goals.
- **Trophy Amber Hover** (`#D97706`): Deepened amber state for interactive secondary triggers.
- **Trophy Amber Light** (`#FEF3C7`): Warm pastel background for achievement banners and secondary callouts.

### Tertiary (Neon Gamification Accents)
- **Neon Mint (Bloom Level 1 - Remember)** (`#A7F3D0`, Text `#065F46`): Foundational coursework and conceptual recall achievements.
- **Neon Cyan (Bloom Level 2 - Understand)** (`#BAE6FD`, Text `#075985`): Comprehension coursework and guided implementation milestones.
- **Neon Lavender (Bloom Level 3 - Apply)** (`#DDD6FE`, Text `#5B21B6`): Practical application in student projects, verified competitions, and multi-source evidence.
- **Neon Amber (Bloom Level 4 - Analyze)** (`#FDE68A`, Text `#92400E`): System analysis, architecture design, certifications, and advanced engineering contributions.
- **Neon Rose (Must-Have Flag Gap)** (`#FECDD3`, Text `#9F1239`): Critical warning flag indicating a missing mandatory skill requirement.

### Neutral
- **Dark Zinc Sidebar** (`#18181B`): Ultra-dark navigation background providing stable visual grounding.
- **Sidebar Surface** (`#27272A`): Elevated dark background for navigation item hover states and user profile cards.
- **Sidebar Border** (`#3F3F46`): 1px structural divider separating navigation segments.
- **Canvas** (`#F8FAFC`): Soft, glare-free light slate workspace background.
- **Surface** (`#FFFFFF`): Crisp pure white background for Bento cards, modals, and tables.
- **Surface Hover** (`#F1F5F9`): Soft interactive hover fill for list rows and secondary cards.
- **Border** (`#E2E8F0`): Default 1px subtle boundary for all cards and dividers.
- **Border Strong** (`#CBD5E1`): Higher contrast border for active inputs and emphasized dividers.
- **Foreground** (`#0F172A`): Deep slate text color ensuring WCAG AA compliant readability.
- **Muted** (`#64748B`): Secondary text for captions, timestamps, and supporting labels.

### Named Rules
**The Rarity of Glow Rule.** Neon pastel accents are strictly reserved for earned Bloom level badges, radar vertices, and alert flags; the canvas stays calm and clean (`#F8FAFC` / `#FFFFFF`) so achievements pop with genuine prestige.
**The Dark Anchor Rule.** The dark sidebar (`#18181B`) anchors navigation with focused discipline, while the content canvas remains luminous, high-contrast, and glare-free.

## Typography

**Display Font:** `Prompt` (Google Fonts, modern loopless Thai sans)
**Body & Code Font:** `Plus Jakarta Sans` (Geometric, high-legibility Latin & numeric sans)

**Character:** The pairing merges the modern, friendly openness of the loopless Thai font `Prompt` with the sharp, technical geometry of `Plus Jakarta Sans`, ensuring numbers, percentages, and IT skill codes stand out with crisp clarity.

### Hierarchy
- **Display** (Bold 700, 2.25rem / 36px, line-height 1.2, letter-spacing -0.02em): Hero page titles and top-level dashboard welcomes.
- **Headline** (Bold 700, 1.875rem / 30px, line-height 1.25, letter-spacing -0.01em): Major section headers and large metric callouts.
- **Title** (Semibold 600, 1.25rem / 20px, line-height 1.4, letter-spacing 0em): Bento card titles and modal headers.
- **Body** (Regular 400 & Medium 500, 0.875rem / 14px, line-height 1.5, letter-spacing 0em): General descriptions, table data, and form fields. Max line length capped at 65–75ch for readable prose.
- **Label** (Semibold 600, 0.75rem / 12px, line-height 1.3, letter-spacing 0.025em): Pill badges, Bloom level badges, status indicators, and table headers.

### Named Rules
**The Loopless Clarity Rule.** Thai headings and body text use the modern loopless `Prompt` for crisp legibility on high-DPI displays without archaic decorative loops.
**The Metric Precision Rule.** Numbers, IT skill codes (e.g., `IT-PROG`, `IT-DESN`, `IT-DBDS`), and percentage indicators strictly render in geometric `Plus Jakarta Sans` with tabular figures.

## Layout

The spatial model is organized around a responsive **Bento Grid** system inside a centered container (`max-w-7xl mx-auto w-full`).

- **Grid System:** Flexible modular CSS Grid (`gap-5` to `gap-6`, 20–24px) supporting 4-column metric overviews, 3-column analysis dashboards, and 2-column detailed inspect views.
- **Sidebar & Shell:**
  - Desktop (`≥ 768px`): Fixed 64-column (`w-64` / 256px) Dark Zinc sidebar on the left, sticky with full viewport height.
  - Mobile (`< 768px`): Sidebar folds automatically into a responsive mobile header with an accessible slide-out drawer or bottom navigation bar.
- **Bento Reflow:** On mobile viewports, multi-column Bento grids collapse cleanly into a single-column stacked layout, preserving touch-target spacing (`min-height: 44px`).
- **Spacing Rhythm:** Base unit is 4px (`0.25rem`). Standard content padding inside Bento modules is 24px (`p-6`), with compact cards at 16–20px (`p-4` to `p-5`).

## Elevation & Depth

Career-Path-Finding utilizes a **Soft Tonal Layering with Floating Surfaces** approach. Surfaces are flat at rest, relying on subtle 1px borders (`#E2E8F0`) and subtle canvas-to-surface contrast (`#F8FAFC` vs `#FFFFFF`) for spatial definition, while soft diffused shadows lift active and interactive elements.

### Shadow Vocabulary
- **Soft Small** (`shadow-soft-sm`: `0 2px 8px -2px rgba(15, 23, 42, 0.05)`): Resting Bento cards and input containers, providing subtle physical presence without heavy dark cast.
- **Soft Medium** (`shadow-soft-md`: `0 8px 24px -4px rgba(15, 23, 42, 0.06), 0 2px 6px -1px rgba(15, 23, 42, 0.04)`): Interactive card hover states, elevated dropdown panels, and popovers.
- **Soft Large** (`shadow-soft-lg`: `0 16px 32px -6px rgba(15, 23, 42, 0.08), 0 4px 12px -2px rgba(15, 23, 42, 0.04)`): Modal dialogs, slide-over verification drawers, and floating banners.

### Named Rules
**The Hover Float Rule.** Bento cards sit quiet and grounded at rest with subtle 1px borders; they lift with `shadow-soft-md` and a smooth translation (`-translate-y-0.5`) only upon hover interaction.
**The Ghost Border Fallback Rule.** Every elevated surface maintains a 1px border (`#E2E8F0` or `#CBD5E1`) so depth is never lost on low-contrast or high-glare displays.

## Shapes

- **Pill Capsules (`rounded-full` / `9999px`):** The primary signature form used for all action buttons, tab triggers, filter chips, and Bloom level badges. Creates an inviting, tactile micro-aesthetic.
- **Bento Box Containers (`rounded-bento` / `1.25rem` / `20px`):** Generous, smooth curvature on all major dashboard modules and cards.
- **Form Controls (`rounded-xl` / `0.75rem` / `12px`):** Input fields, textareas, and select menus utilize a balanced 12px radius matching standard fingertip geometry.
- **Icon Pods (`rounded-xl` to `rounded-2xl`):** Claymorphic matte 3D icon backgrounds utilize rounded squares (`w-8 h-8` or `w-12 h-12`).

## Components

### Buttons
Tactile, pill-shaped triggers with smooth 150ms transitions.
- **Shape:** Full pill capsule (`rounded-full`, 9999px radius).
- **Primary:** `bg-primary text-white hover:bg-primary-hover shadow-soft-sm hover:shadow-soft-md` (padding: `10px 24px`, font-size: `0.875rem`, font-weight: `500`).
- **Secondary:** `bg-secondary text-sidebar hover:bg-secondary-hover shadow-soft-sm` (padding: `10px 24px`).
- **Ghost / Outline:** `border border-border text-foreground hover:bg-surface-hover hover:border-border-strong` (padding: `10px 20px`).
- **States:** Focus rings use `focus:ring-2 focus:ring-primary/20 focus:outline-none`. Disabled buttons use `opacity-50 cursor-not-allowed`.

### Chips & Bloom Level Badges
Compact status capsules displaying competency levels and warning flags.
- **Shape:** Pill capsule (`rounded-full`, padding: `4px 12px`, font-size: `0.75rem`, font-weight: `600`).
- **Level 1 (Remember):** `bg-neon-mint text-neon-mint-text` (`#A7F3D0` / `#065F46`).
- **Level 2 (Understand):** `bg-neon-cyan text-neon-cyan-text` (`#BAE6FD` / `#075985`).
- **Level 3 (Apply):** `bg-neon-lavender text-neon-lavender-text` (`#DDD6FE` / `#5B21B6`).
- **Level 4 (Analyze):** `bg-neon-amber text-neon-amber-text` (`#FDE68A` / `#92400E`).
- **Must-Have Gap Flag:** `bg-neon-rose text-neon-rose-text border border-rose-300` (`#FECDD3` / `#9F1239`).

### Cards / Containers
Modular Bento Box units framing statistical and interactive workflows.
- **Corner Style:** `rounded-2xl` (1.25rem / 20px).
- **Background:** Crisp pure white (`#FFFFFF`).
- **Border:** 1px subtle border (`border-border` / `#E2E8F0`).
- **Shadow:** `shadow-soft-sm` at rest, elevating to `shadow-soft-md` on hover.
- **Internal Padding:** 24px (`p-6`) for standard modules, 16px (`p-4`) for dense metrics.

### Inputs / Fields
Clean, scannable forms with prominent focus indicators.
- **Style:** `bg-canvas border border-border text-foreground text-sm rounded-xl px-3.5 py-2.5`.
- **Focus:** `focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all`.
- **Error:** `border-rose-400 focus:ring-rose-200 text-rose-900`. Error message rendered below field in `text-xs text-rose-500 font-medium`.

### Navigation
- **Desktop Sidebar:** Dark Zinc background (`#18181B`) with 12px rounded items (`rounded-xl px-3 py-2.5`). Active item is highlighted with `bg-primary text-white`, while inactive items use `text-sidebar-muted hover:text-white hover:bg-sidebar-surface`.
- **Mobile Navbar:** Clean white surface (`#FFFFFF`) with 1px border (`border-border`), branding logo on left, and quick action drawer toggle on right.

## Do's and Don'ts

### Do:
- **Do** wrap all interactive call-to-action buttons in full pill capsules (`rounded-full`).
- **Do** reserve neon pastel badge colors strictly for earned Bloom levels and skill alerts.
- **Do** maintain a minimum contrast ratio of 4.5:1 for all text against backgrounds (WCAG 2.1 AA).
- **Do** structure dashboards into modular Bento Grid layouts with consistent 20px (`rounded-2xl`) corners.
- **Do** pair `Prompt` for Thai prose with `Plus Jakarta Sans` for numeric values and IT skill codes.
- **Do** indicate missing must-have competencies with the designated Neon Rose alert flag.

### Don't:
- **Don't** use sharp rectangular corners (`rounded-none` or `rounded-xs`) on interactive buttons.
- **Don't** flood entire card backgrounds or page canvases with intense neon colors.
- **Don't** mix multiple conflicting shadow styles or use harsh pitch-black drop shadows.
- **Don't** display unverified self-declared skills using verified institutional badge styling.
- **Don't** write inline CSS styles or arbitrary ad-hoc hex codes in Blade templates; always use the documented theme tokens.
- **Don't** use clinical corporate gray tables without Bento visual grouping and generous line heights.
