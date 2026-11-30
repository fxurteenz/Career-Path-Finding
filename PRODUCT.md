# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **IT Students (Undergraduate / Tertiary Education):** Primary learners tracking their competency development against the Custom IT Competency Catalog rated by Bloom's Taxonomy (Levels 1–4: Remember, Understand, Apply, Analyze). They need to understand how course performance translates to industry skills, identify skill gaps against target IT roles (Frontend, Backend/Full-stack, Data Analyst, QA/Tester, DevOps/Cloud), follow clear learning roadmaps, and generate verified competency-based resumes with evidence backing.
- **Employers & Recruiters:** Primary talent seekers searching for job-ready IT candidates with verified skills rather than unverified GPAs or buzzwords. They require fast multi-criteria filtering by IT skills and Bloom levels, candidate shortlisting, export capabilities, and direct expression of interest ("Express Interest").
- **Course Instructors & Academic Advisors:** Faculty managing course-to-skill mappings, batch-verifying grades via CSV, reviewing evidence submission queues (projects, competitions, certs), and approving or rejecting claims with feedback.
- **Department Heads & Academic Administrators:** Academic leaders inspecting curriculum-wide skill gap reports, monitoring department-wide verification workloads, and managing master role definitions.
- **External Learners:** Independent practitioners or alumni evaluating skill levels via self-declared artifacts and accessing public roadmaps and resume generation (clearly badged as external/self-declared).
- **System Administrators:** Operational staff managing master catalogs (Custom IT skills, Bloom levels, job roles, curriculum mappings), executing batch CSV imports, monitoring PDPA compliance, and exporting anonymized research data.

## Product Purpose

- Provide an evidence-backed skill measurement, career navigation, and competency resume platform for IT education based on Custom IT Competencies mapped to Bloom's Taxonomy (Levels 1–4: Remember, Understand, Apply, Analyze).
- Solve the disconnect between academic coursework, student extracurricular efforts, and employer hiring standards by converting grades and verified evidence into tangible, traceable competency profiles.
- Success means students clearly see where they stand, know exactly which courses and activities bridge their skill gaps, can produce a verifiable Thai/bilingual competency resume, and employers can discover and recruit certified talent with zero credential doubt.

## Positioning

- Unlike generic LMSs or static resume builders that rely on unverified self-reporting or grades alone, Career-Path-Finding anchors skill levels in a dual-verification mechanism: academic grades mapped to Bloom levels capped by course rigor (Levels 1–2), combined with multi-source evidence verification (≥2 distinct sources required for Levels 3–4) approved by academic advisors and department heads.
- Delivers an interactive 2-track flowchart roadmap (in-curriculum prerequisite courses sequenced to close must-have gaps first + curated co-curricular certifications/activities for mastery) and cryptographic shareable web resumes with granular PDPA privacy controls.

## Operating Context

- **Educational / Institutional Environment:** Anchored in university IT faculties. Semester grade imports, batch CSV provisioning of student and faculty cohorts, and formal advisor approval workflows.
- **Recruitment & Hiring:** Employers access an opt-in talent pool with Instant Access upon email verification, filtering candidates by verified IT competencies and Bloom levels, downloading shortlisted candidate sheets, and signaling hiring interest.
- **Regulatory & Privacy (PDPA):** Strict granular privacy controls allowing students to toggle employer visibility, mask phone numbers, hide raw grades, or exclude specific portfolio projects, with an auditable consent trail.

## Capabilities and Constraints

- **Core Capabilities (17 Must-Have Features F01–F17):**
  - Local authentication with CSV batch provisioning and self-registration with email verification (`F01`).
  - Unified Faculty Dashboard with dual tabs: "Courses I Teach" (grades) and "Advisees" (evidence) (`F02`).
  - Dynamic Job Role and Custom IT Skill Catalog (Bloom Levels 1–4) CRUD (`F03`).
  - CSV course & grade import with pre-validation error preview (`F04`).
  - Customizable grade-to-skill conversion rubrics per course (`F05`).
  - Real-time Bloom skill calculation engine with weighted Job Match % and Must-Have alert flags (`F06`).
  - Career Explorer with multi-role radar chart comparison (`F07`).
  - Interactive 2-track flowchart roadmap respecting course prerequisites and prioritizing must-have skill gaps (`F08`).
  - Semester skill snapshots and historical growth trajectory visualization (`F09`).
  - Evidence submission with 10MB multi-format file uploads and self-declared skill/Bloom claims (`F10`).
  - Advisor/Dept Head verification queue with 3-click batch review and rejection justification (`F11`).
  - Granular PDPA privacy controls, temporary profile hiding, and right-to-be-forgotten data deletion (`F12`).
  - High-fidelity Thai competency resume generation (PDF via `mpdf/mpdf` with embedded Thai fonts) (`F13`).
  - Shareable web resume links with cryptographic tokens, configurable expiry, and view counters (`F14`).
  - Employer talent search and filtering across opt-in profiles with clear internal vs. external badging (`F15`).
  - Candidate shortlisting, CSV export, and one-click "Express Interest" automated notification (`F16`).
  - Research analytics dashboard with 4 reports and anonymized CSV export (`F17`).
- **Technical Constraints:**
  - Full-stack monolith: PHP 8.3, Laravel 11/12, Livewire v4, Alpine.js, Tailwind CSS v4, MySQL 8.0, Docker containerization.
  - Database governance: Schema managed exclusively by Tech Lead; migrations and raw schema changes are strictly prohibited for AI agents.
  - Architecture: Skinny Controller + Form Request Validation + Service Layer (`app/Services/`) with strict typing (`declare(strict_types=1);`).
  - Thai comments and documentation across codebase for maintainability.
  - No unapproved third-party dependencies.

## Brand Commitments

- **Name:** Career-Path-Finding (ระบบค้นหาและพัฒนาเส้นทางอาชีพตามกรอบสมรรถนะ Bloom's Taxonomy)
- **Tone & Voice:** Professional academic rigor combined with modern, encouraging student empowerment. Authoritative yet approachable.
- **Visual & UI Identity:** Modern EdTech LMS with Gamified Bento Grid. Dark Zinc / Deep Violet sidebar (`#18181B`), clean light canvas (`#F8FAFC`), Electric Violet (`#7C3AED`) primary, Vibrant Amber (`#F59E0B`) secondary, and neon pastel badges for Bloom Levels 1–4 (`Mint`, `Cyan`, `Lavender`, `Amber`) and `Rose` for Must-Have alert flags.
- **Language:** Primary interface and validation messages in Thai, with standard English technical terminology and IT skill codes (e.g., `IT-PROG`, `IT-DESN`, `IT-DBDS`).

## Evidence on Hand

- Complete, approved Software Requirements Specification: `docs/SRS.md` (Release v1.1 — Bloom's Taxonomy, 17 Must-Have features, 7 Nice-to-Have, complete entity schema).
- Comprehensive UI/UX Design System Guidelines: `docs/UI_UX_DESIGN_GUIDELINES.md` (Bento layout, 7 screen specs, color tokens, typography, AI prompts).
- Project brief: `docs/skill-platform-brief.md`.
- Development and agent rules: `AGENTS.md`.
- Working database models and seeders in `app/Models/` and `database/`.
- Initial authentication, admin dashboard, and CSV user import routes and views implemented.

## Product Principles

1. **Evidence Precedes Assertion:** A skill is never simply claimed; it is verified through structured course performance or documented, reviewed artifacts. Higher mastery (Levels 3–4) strictly demands multiple distinct corroborations.
2. **Actionable Transparency:** When a student has a skill gap, the system doesn't merely score them down—it provides a concrete, prerequisite-ordered learning path through university courses and targeted co-curricular activities to close that gap.
3. **Dual Credibility (Institutional Anchor + Market Value):** The platform maintains rigorous academic credibility for universities while delivering practical, friction-free talent discovery and verifiable resumes for hiring managers.
4. **Student Agency and Privacy by Design:** Students retain total sovereignty over who sees their data, with granular controls over grades, phone numbers, and individual project visibility, adhering strictly to PDPA.
5. **Clarity Over Clutter:** Academic data (grades, Bloom competency levels, course codes) is presented through scannable Bento layouts, visual radar graphs, and clear status badges so users can absorb complex evaluations at a glance.

## Accessibility & Inclusion

- WCAG 2.1 AA compliance: Minimum 4.5:1 text-to-background contrast ratio across all light canvas and dark sidebar surfaces.
- Native Thai typography readability using loopless modern font `Prompt` paired with `Plus Jakarta Sans` for numeric and skill codes.
- 100% mobile-responsive layout for students and external visitors (responsive bottom navigation / drawer folding, single-column bento reflow).
- Clear semantic cues: Color-coded Bloom levels and alert flags are always accompanied by textual labels or badge icons to ensure accessibility for color-blind users.
