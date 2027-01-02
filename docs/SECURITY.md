# Security Policy and Controls

Target: OWASP ASVS Level 2, with the OWASP Top 10 as the minimum. The rules developers follow are in `.cursor/rules/security.mdc`. This document records which controls exist.

**A control is "In place" only when it is in the code and has been tested. Everything else is planned.**

## Controls

| Area | Control | State |
| --- | --- | --- |
| Headers | CSP without inline code, nosniff, frame denial, referrer and permissions policies | In place |
| Headers | HSTS | Built, off until HTTPS is verified |
| Host header | Only the `APP_URL` host is accepted outside local development | In place |
| Sessions | HttpOnly, SameSite=Lax, Secure in production, JSON serialization | In place |
| Sessions | Regeneration, invalidation after credential changes | In place for administrator sign-in through Fortify |
| CORS | No cross-origin access | In place |
| CSRF | Laravel middleware on all web routes, with a route test | In place. Catalogue admin forms use CSRF tokens. |
| Database | MySQL root refused at startup | In place |
| Database | Separate development and test users; tests refuse the development database | In place |
| Database | Destructive commands blocked in production | In place |
| Database | Injection tests | In place for catalogue search and filters |
| Source | Test that fails on unescaped output, raw SQL, unguarded models, code execution, unsafe DOM writes | In place. A tripwire, not a full analysis. |
| Supply chain | Lock files, audits, npm install scripts disabled, no Composer plugins | In place |
| Secrets | `.env` and `.env.testing` ignored by Git, not world-readable, empty templates | In place. On this Ubuntu Apache host `.env` is `640` so PHP can read it. `.env.testing` is `600`. |
| Local Apache | DocumentRoot is `public/`, default-host deny, local-only access | In place on this Ubuntu machine. Windows hosts are not verified. |
| Authentication | Fortify, throttling, two-factor for admins | In place for the local catalogue admin. Customer accounts are later. |
| Authorization | Policies, ownership checks, access tests | In place for catalogue admin. Customer record ownership starts with accounts. |
| Uploads | Validation, re-encoding, private storage | In place for catalogue photographs |
| Commerce | Server pricing, locking, idempotency, coupon limits | M007 to M009 |
| Audit log | Sensitive admin actions | In place for catalogue admin changes |
| CSV exports | Formula injection protection | M011 |
| Monitoring, backups, HTTPS | See `PRODUCTION-SECURITY.md` | M012 |

## Severity

| Level | Meaning | Rule |
| --- | --- | --- |
| Critical | Direct compromise of the system, payments or many customers | Blocks the milestone |
| High | Serious exposure of data, money or accounts | Blocks the milestone |
| Medium | Limited exposure, or needs other conditions | Remediation documented, or accepted by the owner |
| Low | Small weakness or hardening gap | Tracked |
| Informational | Worth knowing | Tracked if useful |

Severity is judged for the environment where the issue exists. An issue that is only dangerous in production blocks the release instead.

## Customer data

| Data | Purpose | Proposed retention |
| --- | --- | --- |
| Account and addresses | Orders | Until the customer deletes the account |
| Orders | Fulfilment, tax records | As long as tax law requires, then anonymised |
| Gift messages, recipient details | Fulfilment | Removed 12 months after delivery |
| Abandoned cart contact details | Follow-up by staff | 30 days |
| Enquiries | Reply | 24 months |
| Audit log | Accountability | 24 months |
| Application logs | Fault finding | 14 days |

These periods are proposals. **The owner must confirm them, with tax and privacy advice, before M009.**

- Account deletion removes personal data and anonymises orders that must be kept.
- No personal data in URLs, logs or public pages.
- Development and tests use fictitious people only.

## Rules for exceptions

An exception to the security rule needs a finding with the reason, risk, mitigation and the owner's written acceptance. Critical and High findings cannot be accepted for release.
