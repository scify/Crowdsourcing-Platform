# AGENTS.md

Guidance for AI coding agents working in this repository. `CLAUDE.md` imports this file. Setup, commands and
conventions are in `README.md` and `docs/`; changes are recorded in `CHANGELOG.md`.

## Working rules

- Run commands in DDEV (`ddev composer …`, `ddev artisan …`, `ddev npm …`) when the project runs in DDEV
  (`docs/setup-ddev.md`).
- Before a commit, run `ddev composer lint:check` and `ddev composer test`, each as its own command, and read the exit
  code.
- `master` accepts only pull requests with passing status checks (ruleset). Work on a branch.
- Every user-visible change gets an entry under `## [Unreleased]` in `CHANGELOG.md`; deployment-relevant changes
  (new `.env` settings, new commands) say so in the entry. Releases follow "Releasing" in `README.md`.

## Versioning

- The version is defined only in `package.json` (`config('app.version')`). Do not add it to `.env` or to code.
- `config('app.commit')` is the short deployed commit (`App\Utils\DeployedCommit`): the file `REVISION`, written by
  the deploy, or `.git`. The footers show both; `tests/Feature/AppVersionTest.php` checks them.
- Production is deployed by the workflow in the separate repository `scify/crowdsourcing-deployment`. It copies the
  code without `.git`, so it must write `REVISION`.
