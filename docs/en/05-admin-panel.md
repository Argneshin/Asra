---
title: Admin panel
lang: en
order: 5
---

# Admin panel

## Status

Phase 0 has no admin pages. The `admins` table already models the roles:
`owner`, `admin`, `support`.

## Roles

| Role | Access |
| --- | --- |
| owner | Everything, including changing other roles |
| admin | Users, invoices, join channels |
| support | Read-only user support |

## Rules

- Admins authenticate by `telegram_id`; no password is stored.
- Every HTML page must render the footer component or `Branding::footerHtml()`.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
