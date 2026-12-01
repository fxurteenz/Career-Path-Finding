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

<!-- impeccable:design-map -->
Name: Career-Path-Finding
Colors: primary: primary #7c3aed; secondary: secondary #f59e0b; tertiary: neon-mint #a7f3d0; neutral: sidebar #18181b; tertiary: neon-cyan #bae6fd; tertiary: neon-lavender #ddd6fe (+4 more in the sidecar)
Fonts: Prompt (display, headline, title); Plus Jakarta Sans (body, label)
Spacing: xs 0.25rem, sm 0.5rem, md 1rem, lg 1.5rem, xl 2rem
Radius: pill 9999px, bento 1.25rem, card 1rem, field 0.75rem, badge 9999px
North Star: "The Competency Arcade"
Rules:
- The Rarity of Glow Rule. Neon pastel accents are strictly reserved for earned Bloom level badges, radar vertices, and alert flags; the canvas stays calm and clean (`#F8FAFC` / `#FFFFFF`) so achievements pop with genuine prestige.
- The Dark Anchor Rule. The dark sidebar (`#18181B`) anchors navigation with focused discipline, while the content canvas remains luminous, high-contrast, and glare-free.
- The Loopless Clarity Rule. Thai headings and body text use the modern loopless `Prompt` for crisp legibility on high-DPI displays without archaic decorative loops.
- The Metric Precision Rule. Numbers, IT skill codes (e.g., `IT-PROG`, `IT-DESN`, `IT-DBDS`), and percentage indicators strictly render in geometric `Plus Jakarta Sans` with tabular figures.
- The Hover Float Rule. Bento cards sit quiet and grounded at rest with subtle 1px borders; they lift with `shadow-soft-md` and a smooth translation (`-translate-y-0.5`) only upon hover interaction.
- The Ghost Border Fallback Rule. Every elevated surface maintains a 1px border (`#E2E8F0` or `#CBD5E1`) so depth is never lost on low-contrast or high-glare displays.
Elevation:
- Soft Small: shadow-soft-sm
- Soft Medium: shadow-soft-md
- Soft Large: shadow-soft-lg
Don't:
- Don't use sharp rectangular corners (`rounded-none` or `rounded-xs`) on interactive buttons.
- Don't flood entire card backgrounds or page canvases with intense neon colors.
- Don't mix multiple conflicting shadow styles or use harsh pitch-black drop shadows.
- Don't display unverified self-declared skills using verified institutional badge styling.
- Don't write inline CSS styles or arbitrary ad-hoc hex codes in Blade templates; always use the documented theme tokens.
- Don't use clinical corporate gray tables without Bento visual grouping and generous line heights.
Full: .impeccable/design-full.md (read a section when you need its detail)
