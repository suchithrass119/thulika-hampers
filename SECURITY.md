# Security Policy

## Reporting a vulnerability

Please report suspected vulnerabilities privately to the project owner. Do not open a public issue.

> **To be completed before launch:** a dedicated security contact address. The same address goes in `/.well-known/security.txt`.

Include what you found, how to reproduce it, and its likely effect. Please do not access other people's data, disrupt the service, or publish details before a fix is available.

## Supported versions

Only the current `main` branch is maintained. The project is in development and has not been released.

## Documentation

- [Security policy and controls](docs/SECURITY.md)
- [Threat model](docs/THREAT-MODEL.md)
- [Milestone and release checklists](docs/SECURITY-CHECKLIST.md)
- [Test plan](docs/SECURITY-TEST-PLAN.md)
- [Findings](docs/SECURITY-FINDINGS.md)
- [Production security](docs/PRODUCTION-SECURITY.md)
- [Local Apache setup](docs/LOCAL-APACHE-SETUP.md)
- [Backup and restore](docs/BACKUP-RESTORE.md)

Local development uses HTTP on `thulika.localhost` only. Production requires HTTPS. The Apache site must serve `public/` and refuse `.env`, Git files, logs, dumps and setup scripts.
