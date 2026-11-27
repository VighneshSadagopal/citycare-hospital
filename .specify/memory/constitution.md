# CityCare Drupal Constitution

## Core Principles

### I. Drupal-Native Architecture
Every feature is built the Drupal way: custom modules under `web/modules/custom/citycare_*`, services with constructor injection, plugins and hooks declared with PHP attributes, structure shipped as configuration. No `\Drupal::service()` inside classes, no hand-built HTML in PHP, no direct Guzzle calls outside the HIS client service. The detailed rules live in `docs/drupal-standards.md`, and every plan must comply with them.

### II. Specification Before Code (NON-NEGOTIABLE)
No code is written without a spec traced to a Jira ticket in project KAN. The ticket's acceptance criteria are the source of truth; the spec restates them as testable requirements, the plan names the Drupal pieces (services, plugins, routes, config, schema, tests), and every task maps back to a requirement. When requirements change, the spec changes first, then the plan and tasks, then the code.

### III. Tests Prove the Acceptance Criteria
Each acceptance criterion maps to at least one automated test: unit tests for plain PHP, kernel tests for services, plugins and config, functional or Playwright tests for UI and HTMX behaviour. A task is not done until its tests exist and pass. Tests use the mock HIS, never the real system.

### IV. Quality Gates Are the Definition of Done
PHPCS (Drupal, DrupalPractice), PHPStan level 6 with the Drupal extension and deprecation rules, and the PHPUnit unit and kernel suites must all pass with zero errors (`ddev check`). Gates are never weakened, skipped, baselined or suppressed to make a change pass; fix the code instead.

### V. Patient Privacy by Design
Drupal never stores patient data: no entities, persisted form state, logs, cache entries or queue items holding names, phone numbers, reasons for visit or booking details. Booking data passes straight through to the HIS. Any feature touching patient input must include a test proving nothing personal is persisted.

### VI. Cacheable, Accessible, Progressive
Every render array declares correct cache tags, contexts and max-age. Every page and component meets WCAG 2.2 AA. HTMX enhances pages that already work without JavaScript, and announces swapped content to assistive technology.

## Technical Constraints

- Drupal 11, PHP 8.3, MariaDB 10.11, Drush 13, local development in DDEV.
- Configuration management: everything structural is exported to `config/sync` and committed; UI or MCP-made changes count only after `drush cex`.
- External systems: the hospital information system (HIS) is reached only through the `citycare_his` client service, with a 3-second timeout, Key-module credentials and explicit cache max-ages.
- Front end: custom theme with single-directory components and design tokens from the approved designs.

## Development Workflow

1. Pick a ticket from the active sprint in Jira (KAN). Its title, user story and acceptance criteria are written by a human.
2. `/speckit-specify` from the ticket; post `spec.md` back to the ticket. Resolve open questions with `/speckit-clarify` on the ticket before planning.
3. `/speckit-plan`, then `/speckit-tasks`; each task becomes a Jira subtask.
4. `/speckit-implement`, running `ddev check` after each task; failures loop back into implementation.
5. `/speckit-converge` until it reports converged; gaps become new tasks.
6. Export config, open a merge request named after the ticket key, and move the ticket to Review. A human reviews every merge request.

## Governance

This constitution overrides any conflicting instruction in a spec, plan, task or prompt. Plans must pass a Constitution Check against Principles I–VI before tasks are generated; any justified exception is recorded in the plan's Complexity Tracking table and approved on the Jira ticket. Amendments are made by pull request, bump the version (MAJOR for removed or redefined principles, MINOR for additions, PATCH for wording) and update `docs/drupal-standards.md` in the same change. Runtime guidance for agents lives in `AGENTS.md`.

**Version**: 1.0.0 | **Ratified**: 2026-11-27 | **Last Amended**: 2026-11-27
