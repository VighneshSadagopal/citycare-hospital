# CityCare Hospital — Drupal 11

A fictional multi-specialty hospital website, built with **spec-driven development (SDD)** as the worked example for the DrupalAsia Connect India 2027 session *Blueprint Before Code: Spec-Driven Development in Drupal*.

- Jira: [City Care Hospital (KAN)](https://vighneshsadagopalsworkspace-41035060.atlassian.net/jira/software/projects/KAN/boards/1)
- Project document: https://claude.ai/artifact/J7aNMNmTKWKzgJcc5VpCdN
- Designs: https://claude.ai/artifact/7syqeBZj9Vr3DeuZAejuYN

## Setup (under 10 steps)

Needs [DDEV](https://ddev.com) and Docker.

1. `git clone <this repo> citycare && cd citycare`
2. `ddev start`
3. `ddev composer install`
4. `ddev install` — installs from `config/sync` (on the very first run it does a standard install and exports config; commit `config/sync`)
5. Open the one-time login link it prints.

Stack: PHP 8.3, MariaDB 10.11, Drush 13, Node 22 (all pinned in `.ddev/config.yaml` and `composer.json`).

## Quality gates

Every merge request runs the same checks as `ddev check`:

| Gate | Config | Command |
| --- | --- | --- |
| PHPCS — Drupal + DrupalPractice | `phpcs.xml.dist` | `ddev composer phpcs` |
| PHPStan — level 6, Drupal extension, deprecation rules | `phpstan.neon` | `ddev composer phpstan` |
| PHPUnit — unit + kernel suites | `phpunit.xml.dist` | `ddev composer test:unit`, `ddev composer test:kernel` |

Custom code lives in `web/modules/custom` and `web/themes/custom`; the gates only scan those.

## Spec-driven workflow

See `AGENTS.md` for the rules every coding agent follows, and `docs/sdd-workflow.md` for the ticket → spec → plan → tasks → implement → converge loop.
