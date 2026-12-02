---
title: Troubleshooting
lang: en
order: 8
---

# Troubleshooting

## The installer returns 403

`config/installed.lock` exists. Delete that single file to re-run the installer.

## "Connection failed" on step 3

- Check the MySQL host (`localhost` or the server IP).
- The database user needs `CREATE` rights.
- Do not wrap the password in quotes.

## The bot token is rejected

- Re-issue the token from `@BotFather`.
- If the server cannot reach `api.telegram.org`, use a trusted proxy.

## Pages render without CSS

Check that `installer/assets/installer.css` exists next to `index.php`.

## Quick health check

```bash
curl -s https://example.com/health
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
