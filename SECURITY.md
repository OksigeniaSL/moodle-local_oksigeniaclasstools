# Security policy

## Reporting a vulnerability

If you find a security issue in `local_oksigeniaclasstools`, **do not open a public GitHub issue**. Use
GitHub's private vulnerability reporting instead:
<https://github.com/aguatacuperche/moodle-local_oksigeniaclasstools/security/advisories/new>

Please include the affected plugin version, Moodle and PHP versions, a minimal proof of concept or reproduction
steps, and your assessment of impact.

## Response timeline

| Step | Target |
|---|---|
| Acknowledgement of the report | Within 5 business days |
| Initial assessment + severity rating | Within 10 business days |
| Patched release | Depends on severity; critical issues get out-of-band releases |

## Supported versions

Security patches land on the latest released line. Older versions are not back-patched.

| Plugin version | Status |
|---|---|
| `0.5.x` | Supported |
| `< 0.5` | Unsupported — upgrade |

## Scope

This policy covers the code in this repository: the plugin (PHP) and the board screen in `app/`. It does **not**
cover Moodle core; for Moodle core issues follow the
[official Moodle security process](https://docs.moodle.org/en/Reporting_security_issues).

The plugin shows student names and profile photos to users with `local/oksigeniaclasstools:use` in a course, and
stores picks and teachers' kept tools. Reports about data reaching users who should not see it are in scope.

## Out of scope

- Configuration choices by the site administrator (e.g. capability overrides that grant the tools to roles you did
  not intend).
- Visual collisions with site-specific themes (file as a bug).
