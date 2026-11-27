---
description: Build one Jira ticket end to end with spec-driven development (ticket → spec → plan → tasks → implement → gates → converge), syncing everything back to Jira.
argument-hint: KAN-<n>
---

Implement Jira ticket **$ARGUMENTS** in the CityCare Drupal project using spec-driven development.

Read `AGENTS.md`, `docs/drupal-standards.md` and `.specify/memory/constitution.md` first. Jira site: `vighneshsadagopalsworkspace-41035060.atlassian.net`, project KAN. Use the Atlassian MCP for every Jira step.

1. **Read the ticket.** Fetch $ARGUMENTS with its summary, description, acceptance criteria, labels, sprint, parent epic and links. Stop and say so if it has no acceptance criteria or is not in the active or next sprint.
2. **Specify.** Run `/speckit-specify` with the ticket's user story and acceptance criteria verbatim, plus "Jira: $ARGUMENTS". Name the feature after the ticket (e.g. `kan-30-slot-picker`).
3. **Clarify.** If the spec has `[NEEDS CLARIFICATION]` items, run `/speckit-clarify`, post the questions as one comment on $ARGUMENTS, and stop until they are answered there. Do not guess.
4. **Post the spec.** Add a comment to $ARGUMENTS headed "Spec (SDD pipeline)" with the spec's requirements and success criteria, and the path to `spec.md`.
5. **Plan.** Run `/speckit-plan`. The plan must name the Drupal pieces (module, services, plugins, routes, config and schema, cache metadata, tests) and pass the Constitution Check. Comment the plan summary on the ticket.
6. **Tasks.** Run `/speckit-tasks`, then `/speckit-analyze`; fix any inconsistency at its source. Create one Jira subtask under $ARGUMENTS per task, titled with the task ID (T001 …) and description.
7. **Implement.** Move $ARGUMENTS to In Progress. Run `/speckit-implement` task by task. After each task run `ddev check` (or `composer check` outside DDEV); on failure fix and re-run before moving on. Transition each subtask to Done as its task completes.
8. **Converge.** Run `/speckit-converge`; implement any tasks it appends (creating their subtasks) until it reports converged.
9. **Finish.** If structure changed, run `drush cex`. Commit on a branch `$ARGUMENTS-<slug>` with messages starting `$ARGUMENTS:`. Comment a summary on the ticket (what was built, tests added, gate results) and move it to Review. A human reviews and merges.

Never weaken a gate, skip a test, store patient data, or write code before steps 2–6 are done.
