# Spec-driven workflow

How a Jira ticket becomes merged Drupal code on CityCare. One command runs the whole loop: `/implement-spec KAN-n`.

| Step | Tool | Lands in | Synced to Jira |
| --- | --- | --- | --- |
| 1. Ticket ready | Human | Jira: title, user story, acceptance criteria, sprint | — |
| 2. Specify | `/speckit-specify` | `specs/<nnn-feature>/spec.md` | Comment on the ticket |
| 3. Clarify | `/speckit-clarify` | `spec.md` clarifications | Questions as a comment; answers on the ticket |
| 4. Plan | `/speckit-plan` (+ BMad architect for bigger features) | `plan.md`, `data-model.md`, `contracts/` | Plan summary comment |
| 5. Tasks | `/speckit-tasks`, `/speckit-analyze` | `tasks.md` | One subtask per task |
| 6. Implement | `/speckit-implement` (BMad dev agent rules) | Code in `web/modules/custom` | Ticket In Progress; subtasks to Done |
| 7. Gates | `ddev check` after every task | — | Results in the final comment |
| 8. Converge | `/speckit-converge` | New tasks if gaps | New subtasks |
| 9. Review | Merge request, human review, `bmad-code-review` | Branch `KAN-n-<slug>` | Ticket to Review |

## The layers

- **Requirements:** Jira project KAN. Humans own titles, stories and acceptance criteria.
- **Rules:** `docs/drupal-standards.md` (Drupal practice), `.specify/memory/constitution.md` (non-negotiables), `AGENTS.md` (how to work in this repo).
- **Agents:** Spec Kit skills in `.claude/skills/speckit-*`; BMad agents in `.claude/skills/bmad-*`, made Drupal-aware by the overrides in `_bmad/custom/`.
- **Gates:** PHPCS, PHPStan level 6, PHPUnit — locally (`ddev check`) and in CI (`.github/workflows/ci.yml`).
- **UI work:** structural changes made through the Drupal UI or a Drupal MCP server are exported with `drush cex` and committed, so the spec stays the source of truth.

## Not installed yet

- BMad Builder (`bmb`), for building custom Drupal agents: `npx bmad-method install --modules bmb --tools claude-code` (needs GitHub API access; the build workspace was rate-limited).
- Community Drupal agent skills (`drupal/ai_best_practices`): add once the project is installed, then point `docs/drupal-standards.md` at anything they cover better.
