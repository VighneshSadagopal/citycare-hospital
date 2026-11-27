# AGENTS.md

Instructions for every coding agent working in this repository (Claude Code, Codex, Cursor, Copilot). `CLAUDE.md` is a symlink to this file.

<!-- bmad:context -->
<!-- Verified 2026-11-27 against 446e450. Managed by bmad-project-context; edits inside this block are replaced on refresh. Keep anything you want preserved outside the markers. -->

## citycare-drupal

CityCare Hospital website: Drupal 11, PHP 8.3, MariaDB, DDEV. Built spec-first: every change starts from a Jira ticket in project KAN and goes through Spec Kit (`specs/`) and the BMad agents (`_bmad/`). Drupal rules live in `docs/drupal-standards.md`; the workflow in `docs/sdd-workflow.md`.

## Policy

- Never write code without a ticket key (KAN-n) and a spec in `specs/`; start with `/implement-spec KAN-n`.
- Never weaken a quality gate (baseline entries, `phpcs:ignore`, skipped tests); fix the code instead.
- Never store patient data in Drupal — not in entities, logs, cache or queues; pass it to the HIS and log only the doctor ID.
- Never commit secrets; read credentials through the Key module.

## Where things are

- Custom modules: `web/modules/custom/citycare_*`, all depending on `citycare_core`. Custom theme: `web/themes/custom`.
- Config: `config/sync` (export with `drush cex`). Specs, plans, tasks: `specs/<nnn-feature>/`.
- Before writing Drupal code, read `docs/drupal-standards.md`.
- Ticket backlog and acceptance criteria: Jira project KAN (Atlassian MCP), designs linked from each ticket.

## Running and verifying

- Run `ddev check` after every task: PHPCS, PHPStan level 6, PHPUnit unit and kernel; CI runs the same set on every pull request.
- Outside DDEV, `composer check` runs the same gates; kernel tests then need `SIMPLETEST_DB=sqlite://localhost//tmp/test.sqlite`.
- First install: `ddev start && ddev composer install && ddev install`.

## Conventions that differ from defaults

- Hooks are `#[Hook]` methods in `src/Hook/`, not functions in `.module`.
- Plugins use PHP attributes, not annotations.
- UI or MCP changes to structure count only after `drush cex` and a commit of `config/sync`.
- Use the mock HIS (Sprint 4, KAN-33) in every test that touches the HIS.

## Known pitfalls

- Agents reach for `\Drupal::service()` inside classes; inject through `create()` instead.
- Render arrays without cache tags look fine locally and go stale in production; add tags, contexts and max-age every time.

<!-- /bmad:context -->

## Spec-driven commands

| Command | What it does |
| --- | --- |
| `/implement-spec KAN-n` | Full loop for one Jira ticket: read ticket → specify → clarify → plan → tasks → implement → check → converge, syncing to Jira |
| `/speckit-specify`, `/speckit-plan`, `/speckit-tasks`, `/speckit-implement`, `/speckit-converge` | Individual Spec Kit steps |
| `bmad-agent-architect`, `bmad-agent-dev`, `bmad-code-review` | BMad agents with CityCare's Drupal overrides (`_bmad/custom/`) |
