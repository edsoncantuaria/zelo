# Security Policy

## Supported versions

Security fixes are applied to the current `main` branch and the latest release.

## Reporting a vulnerability

Please do not open a public issue for a suspected vulnerability. Report it privately by email to the maintainer via https://edsondev.com.br (contact form) with:

- the affected version or commit;
- steps to reproduce and the expected impact;
- any proof-of-concept (keep it minimal and non-destructive).

You will get an acknowledgement when the report is reviewed. Please allow a reasonable time for a fix before public disclosure.

## Scope notes

Zelo is a small rental-tracking app for individual landlords. It stores account and rental data in a local SQLite database. It does not process payments, does not integrate with banks, and does not handle PIX. Reports about authorization bypass (IDOR), CSRF, injection, authentication flaws, or accidental data exposure in Zelo's own code are in scope.
