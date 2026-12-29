# Security Checklists

## Milestone gate

Copy the results into `SECURITY-FINDINGS.md` for each milestone. "Not applicable" needs a reason.

| # | Review | How |
| --- | --- | --- |
| 1 | New attack surface | List new routes, inputs, uploads, jobs, commands and integrations. Update `THREAT-MODEL.md`. |
| 2 | Authentication and authorization | Every new route: who may use it, which policy, which ownership check, which test |
| 3 | Input validation | Form Request on every input; allowlists for sort, filter and status |
| 4 | Database queries | Read each new query; any raw SQL |
| 5 | Output escaping | Read each new view and script; admin content included |
| 6 | Dependencies | `composer audit --locked`, `npm audit`, licenses, need |
| 7 | Regression tests | `composer check` and `composer security` |
| 8 | Secrets | Secret scan of files and Git history |
| 9 | Findings | Recorded with severity, evidence and fix |
| 10 | Remaining risk | Reported to the owner, including what was not tested |

Result:

- Open Critical or High: **blocked**.
- Open Medium: needs documented remediation or the owner's acceptance.
- Otherwise: ready for the owner's approval.

## Production release gate

None of these has been completed.

- [ ] Full application security review
- [ ] ASVS Level 2 requirements checked one by one, with evidence
- [ ] Authorized scan of staging (OWASP ZAP)
- [ ] Manual access-control testing for every role
- [ ] Manual business-logic testing: prices, coupons, stock, order status, payment confirmation
- [ ] Every Critical and High finding resolved
- [ ] Every remaining finding resolved or accepted in writing
- [ ] Security-supported PHP version, with the test suite passing on it
- [ ] Security-supported Laravel version and major dependencies
- [ ] Production configuration checked against `PRODUCTION-SECURITY.md`
- [ ] HTTPS verified, then HSTS enabled in steps
- [ ] `.env`, `.git`, logs, backups and configuration files unreachable from outside
- [ ] Backup restored successfully on a separate machine
- [ ] Logging, alerts and uptime monitoring checked with a test event
- [ ] Data retention confirmed by the owner and working
- [ ] Security contact published
- [ ] Final security assessment report produced
