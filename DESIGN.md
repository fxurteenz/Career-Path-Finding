---
name: Career-Path-Finding
description: ระบบค้นหาและพัฒนาเส้นทางอาชีพตามกรอบสมรรถนะ Bloom's Taxonomy
colors:
  primary: "#5b21b6"
  primary-hover: "#4c1d95"
  primary-light: "#ede9fe"
  primary-bright: "#8b5cf6"
  primary-soft: "#ddd6fe"
  paper: "#fafafa"
  paper-deep: "#f4f4f5"
  primary-deep: "#2e1065"
  primary-deep-surface: "#3f1d7a"
  primary-deep-border: "#4c2a8f"
  primary-deep-muted: "#c4b5fd"
  secondary: "#facc15"
  secondary-hover: "#eab308"
  secondary-light: "#fef9c3"
  secondary-foreground: "#1e1033"
  secondary-text: "#a16207"
  bubblegum: "#f9a8d4"
  bubblegum-text: "#be185d"
  ink: "#1e1033"
  ink-muted: "#4b4763"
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
    textColor: "{colors.ink}"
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
  card-sticker:
    backgroundColor: "{colors.surface}"
    rounded: "{rounded.bento}"
    padding: "24px"
  button-sticker:
    backgroundColor: "{colors.secondary}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "8px 16px"
  sidebar-student:
    backgroundColor: "{colors.paper-deep}"
    textColor: "{colors.ink}"
---

# Design System: Career-Path-Finding

> **อัปเดต 2026-12-04 (polish/student-dashboard):** เปลี่ยนสีแบรนด์เป็นสีประจำมหาวิทยาลัยราชภัฏบุรีรัมย์ (ม่วง-เหลือง) ทั้งระบบ
> และเพิ่มสไตล์ **"Notebook Arcade"** (ขอบหนา + เงาทึบ + พื้นกระดาษกราฟ) สำหรับ **ฝั่งผู้เรียนเท่านั้น** (`components/layouts/student.blade.php` และหน้าใน `resources/views/student/`)
> หากไฟล์ `.impeccable/design-full.md` / `design.json` ขัดกับเอกสารนี้ **ให้ยึด DESIGN.md เป็นหลัก** (ไฟล์ sidecar ยังเป็นค่าก่อนอัปเดต รอสร้างใหม่ด้วย impeccable)
> **อัปเดตรอบ 2 (2026-12-04):** ปรับสัดส่วนสีเป็น 60-30-10 (ม่วงนำ เหลืองเป็นสีเน้นเท่านั้น), เพิ่ม Micro-interaction และ Custom Cursor ฝั่งผู้เรียน
> **อัปเดตรอบ 3 (2026-12-05):** พื้นหลังกระดาษกราฟเคลื่อนที่ช้า ๆ (`.arcade-grid`), ไฮไลท์หัวข้อเปลี่ยนเป็นเส้นปากกาใต้ตัวอักษร, เพิ่มสีชมพู Bubblegum เป็นสีเน้นตัวที่ 2 (สัดส่วน 60/30/7/3) และปรับตัวอักษรให้คมชัดอ่านง่ายขึ้น

<!-- impeccable:design-map -->
Name: Career-Path-Finding
Colors: primary: primary #5b21b6 (BRU Royal Purple); secondary: secondary #facc15 (BRU Golden Yellow, reward accent only); accent: bubblegum #f9a8d4 (decoration accent only); neutral: paper #fafafa; neutral: ink #1e1033; neutral: sidebar #18181b (staff portals); tertiary: neon-mint #a7f3d0; tertiary: neon-cyan #bae6fd; tertiary: neon-lavender #ddd6fe (+4 more in the sidecar)
Fonts: Prompt (display, headline, title); Plus Jakarta Sans (body, label)
Spacing: xs 0.25rem, sm 0.5rem, md 1rem, lg 1.5rem, xl 2rem
Radius: pill 9999px, bento 1.25rem, card 1rem, field 0.75rem, badge 9999px
North Star: "The Competency Arcade" — student area rendered as a "Notebook Arcade" (playful sticker cards on graph paper)
Scope:
- Brand colours (`primary`, `secondary`, `ink`) apply system-wide.
- Notebook Arcade styling (ink borders, hard shadows, graph paper, stickers) applies to the student/external area only. Staff portals (admin, faculty, employer) keep the soft style: dark zinc sidebar, 1px slate borders, `shadow-soft-*`.
Rules:
- The 60/30/7/3 Rule (student). Purple leads; yellow and pink are rare.
  - **60% neutral:** `surface` white cards on `paper` (#FAFAFA), with neutral grey graph lines.
  - **30% purple family:** `primary` actions and active states (including the active sidebar item), `primary-bright` for gradient ends, `primary-soft` for the heading marker and text selection, `primary-light` for pills and active nav.
  - **7% yellow (reward):** only for "reward" moments: the CP logo seal, the level star sticker, the EXP tip dot, the star icon in the LV pill, the activity "Boss Quest" track, the radar target fill, and click-burst sparks (2 of 8).
  - **3% Bubblegum pink (decoration):** `bubblegum` (#F9A8D4) is a playful accent only: the hero tape strip (`bg-bubblegum/90`), the active-nav dot, and click-burst sparks (2 of 8). Use `text-bubblegum-text` (#BE185D) if pink text is ever required.
  - Pink is never a status colour (not error, warning or success; those stay with the neon pastels such as `neon-rose`), never a button background, and never a large surface.
  - Saturated `secondary` yellow is never a large surface, a button background, or a text colour on white; use `text-secondary-text` (#A16207) when gold text is required.
- The Ink Not Black Rule. Thick outlines and hard shadows use `ink` (#1E1033, near-black purple), never pure `#000`, so the sticker look stays on-brand.
- The Notebook Canvas Rule (student). The page background is the `.arcade-grid` layer (`<div aria-hidden="true" class="arcade-grid">`, the first child of `<body>` in the student layout): thin neutral grey graph-paper lines from `resources/images/background.svg` (32px minor cells `#ECECEC`, 160px major lines `#DCDCDC`) on `paper`. The layer is `position: fixed; z-index: -1; pointer-events: none`. Cards stay solid white on top, so the grid only shows in the gutters and never sits behind text.
- The Moving Graph Paper Rule (student). The grid's `::before` drifts diagonally one tile (160px) every 16s (`grid-drift`, linear, `translate3d` so it runs on the GPU). While the mouse is held down the whole grid zooms to `scale: 1.05` with `ease-spring` (fine pointers only; Alpine `gridPressed` on `<body>`). It is the only animation allowed to loop forever, because it is background decoration and never carries information. Under reduced motion it stands still and does not zoom.
- The Sticker Card Rule (student). Top-level cards: `bg-surface rounded-bento border-2 border-ink shadow-hard`. Tiles nested inside a card: `bg-paper border border-ink/15`, with no shadow. Badges and pills: `border border-ink`. Empty or "coming soon" states: `border-2 border-dashed border-ink/30`.
- The Hover Lift Rule (student). Bento cards lift with `hover:-translate-y-1 hover:shadow-hard-lg` and `ease-spring`. Sticker buttons lift on hover and press flat on click (`active:translate-y-0 active:shadow-none`). Every motion pairs with `motion-reduce:` overrides.
- The Marker Highlight Rule. Card headings wrap their text in `<span class="marker-highlight">`, a thick lavender (`primary-soft`) marker stroke (0.28em) drawn **below** the text, never behind the glyphs, so the heading keeps full ink contrast. It draws in from left to right on load and repeats on every wrapped line (`box-decoration-break: clone`). Use it on headings only, never on body copy.
- The Playful Tilt Rule. Small decorative tilts (`-rotate-3` on the avatar or logo tile, `rotate-12` on the level star sticker, the lavender tape strip on the hero card) are allowed on decorative elements only, never on text blocks, form fields or data.
- The Grey Notebook Sidebar Rule (student). The student sidebar and mobile drawer use light neutral grey `bg-paper-deep` (#F4F4F5) with `text-ink`, `text-ink-muted` for secondary text, and a 2px `border-ink` edge. Full purple, cream-yellow and white sidebars were tried; purple read as too heavy and white merged with the cards, so light grey separates navigation from the white content cards while keeping the focus on them. The CP logo is a purple sticker (`bg-primary text-white border-2 border-ink`). The active item is a purple sticker (`bg-primary text-white border-2 border-ink shadow-hard-sm`) with a small Bubblegum pink dot; hover is `bg-secondary/50`. "Coming soon" chips and the logout button are white (`bg-surface`) with ink borders. Focus rings use `ring-primary` (consistent with the rest of the student area). `primary-deep*` tokens are no longer used by the sidebar. The mobile bottom-nav active tab is `bg-primary text-white`. Staff portals keep the Dark Anchor zinc sidebar (`sidebar` #18181B).
- The Rarity of Glow Rule. Neon pastel accents are strictly reserved for earned Bloom level badges, radar vertices, and alert flags; card surfaces stay white so achievements pop.
- The Loopless Clarity Rule. Thai headings and body text use the modern loopless `Prompt`, loaded in weights 300–800. Pixel or display fonts are not used because they cannot render Thai.
- The Sharp Text Rule (student). Text must look crisp:
  - Thai descriptive text (descriptions, empty states, alerts, meta lines, modal body) is at least `text-sm` with `leading-relaxed`. `text-xs` is only for badges, pills, codes and numbers.
  - Secondary text uses `text-ink-muted` (#4B4763, about 8.8:1 on white), not the slate `text-muted`.
  - Entrance animations use `backwards` fill (`animate-pop-in`), so once they finish the element has no leftover `transform` and the text is not rendered on a blurry compositor layer.
  - `antialiased` is set on `<body>`.
- The Metric Precision Rule. Numbers, IT skill codes (e.g., `IT-PROG`, `IT-DESN`, `IT-DBDS`), and percentage indicators render in the normal sans fonts with `tabular-nums tracking-wide`; `font-mono` is not used because it has no Thai glyphs and looks thin. Key metrics (Job Match %, Bloom counts) use `font-extrabold text-ink`.
- The Token-Fed Charts Rule. Chart.js colours are read at runtime from the CSS variables (`--color-primary`, `--color-secondary`, `--color-ink`, …). `@theme static` guarantees they exist, so no hex values are duplicated in Blade. Radar: player = purple solid line with a translucent purple fill; target = ink dashed line with a translucent yellow fill (20%). The chart grows from the centre with `easeOutBack`.
- The Readable Data Rule (micro-interactions). Animate only containers and decorations, never the information a user has to read: numbers, labels and statuses always show their real value from the first frame. Count-up numbers, scrambling text and auto-cycling content are not allowed.
- The Micro-interaction Catalogue (student). Reuse these instead of inventing new ones:
  - **Ambient:** the graph-paper background drifts slowly and zooms slightly while the mouse is pressed (see The Moving Graph Paper Rule).
  - **Entrance:** cards `animate-pop-in`, staggered via `[animation-delay:80ms…320ms]`; chips and quests are staggered by `staggerClass(index)`.
  - **Progress visuals:** the Job Match ring draws in (`animate-ring-draw`); the EXP bar fills from the left (`animate-bar-grow`) and gets one shine sweep (`animate-shine`); the level star pops (`animate-star-pop`); heading highlighters draw in.
  - **Feedback:** switching Target Class triggers `animate-bump` on the ring and the % pill. The skill filter uses a sliding purple thumb. Disabled or "coming soon" items `animate-wiggle` on hover.
  - **Hover:** cards lift; Bloom tiles lift and tilt 1°; chips lift and their level badge scales; quests and activity rows nudge right; icons rotate or scale inside their buttons.
  - **Click burst:** `resources/js/arcade.js` spawns 8 dots at the pointer (4 purple, 2 Bubblegum pink, 2 yellow) on clickable elements inside `[data-arcade]`. It skips disabled and `aria-disabled` elements and never blocks the click.
  - **Modal:** spring entrance (`scale-90 rotate-2` to `scale-100 rotate-0`).
- The Reduced Motion Rule. `prefers-reduced-motion: reduce` disables every animation and transition inside `[data-arcade]` (a global rule in `app.css`, which also covers `::before`, so the moving grid stands still and the press zoom is off). Click bursts and the Chart.js animation also check it in JS.
- The Arcade Cursor Rule (student). `<body data-arcade>` enables custom SVG cursors on fine pointers only (mouse/trackpad):
  - `resources/images/cursors/arrow.svg`: purple arrow with a white outline and an ink hard shadow; hotspot 4,3.
  - `resources/images/cursors/pointer.svg`: white glove with an ink outline, a purple cuff and a yellow sparkle; hotspot 12,3; used on links, buttons, selects and `[role=button]`.
  - Text fields keep the native I-beam, and disabled or `aria-disabled` items keep `not-allowed`.
  - These cursor rules are unlayered on purpose so they win over Tailwind `cursor-*` utilities. Staff portals keep the system cursors.
Elevation:
- Soft Small / Medium / Large: shadow-soft-sm, shadow-soft-md, shadow-soft-lg (staff portals)
- Hard Small: shadow-hard-sm (`2px 2px 0 0 ink`): buttons, chips, selects, active nav (student)
- Hard: shadow-hard (`4px 4px 0 0 ink`): bento cards, hero card, Job Match ring (student)
- Hard Large: shadow-hard-lg (`6px 6px 0 0 ink`): card hover state, modal dialogs (student)
Motion:
- ease-spring: `cubic-bezier(0.34, 1.56, 0.64, 1)`, a slight overshoot for lifts, presses, pops and bumps (200–650ms)
- Durations: hover 200–300ms · entrance 520ms · progress draw 900–1000ms · burst 520ms · grid drift 16s per tile. Nothing loops forever, except the background grid drift.
Contrast (WCAG AA, checked):
- white on primary ≈ 9:1 · primary on primary-light ≈ 7.5:1 · ink on secondary ≈ 11.7:1 · secondary-text on white ≈ 4.9:1 · ink-muted on white ≈ 8.8:1 (on paper ≈ 8.4:1) · bubblegum-text on white ≈ 6.0:1 · ink on bubblegum ≈ 9.8:1
Don't:
- Don't use yellow (`secondary`) as a text or thin-line colour on white; it fails contrast. Use `text-secondary-text` or `ink`.
- Don't use pure black (`#000`) or blurred dark drop shadows. Hard shadows are `ink` with zero blur, and only in the student area.
- Don't mix soft and hard shadows on the same screen. Staff portals use soft shadows; the student area uses hard shadows.
- Don't put a shadow on tiles nested inside a card. Only one level of elevation is allowed per card.
- Don't place the graph-paper grid behind text. Content always sits on solid `surface` cards.
- Don't use sharp rectangular corners (`rounded-none` or `rounded-xs`) on interactive buttons.
- Don't flood entire card backgrounds or page canvases with intense neon colours.
- Don't display unverified self-declared skills using verified institutional badge styling.
- Don't write inline CSS styles or arbitrary ad-hoc hex codes in Blade templates; always use the documented theme tokens. New tokens go in `resources/css/app.css` `@theme static`.
- Don't use clinical corporate grey tables without Bento visual grouping and generous line heights.
- Don't use yellow for large areas, primary buttons or more than about 7% of a screen; purple carries the brand.
- Don't use Bubblegum pink for status (error, warning, success), buttons or large areas; it is decoration only, at about 3% of a screen.
- Don't put a filled highlight behind heading text; the marker goes under the text.
- Don't use `font-mono` or `text-xs` for Thai sentences.
- Don't add infinite or looping animations (the background grid drift is the only exception), or animate values that users read (counters, scores, statuses).
Full: .impeccable/design-full.md (read a section when you need its detail; DESIGN.md wins where they differ)
