---
name: deploy-vbx-cms
description: >-
  Deploy VBX WordPress plugin (vbx-core) and theme (vbx-theme) to VBOS CMS over
  plain FTP. Use when the user asks to deploy, sync, upload, or publish
  vbx-core, vbx-theme, plugin, theme, or WordPress CMS to the FTP host.
---

# Deploy VBX CMS (FTP)

Deploy local WordPress packages to VBOS CMS:

| Local | Remote |
|-------|--------|
| `vbx-core/` | `/wp_data/wp-content/plugins/vbx-core/` |
| `gk-block-mcp/` | `/wp_data/wp-content/plugins/gk-block-mcp/` |
| `vbx-theme/` | `/wp_data/wp-content/themes/vbx-theme/` |

## Connection

- Host: `face-id.cloud`
- Port: `42121`
- User: `vbx`
- Protocol: **plain FTP** (not SFTP, not FTPS)
- Encryption: none
- Transfer mode: **Passive** (required)
- Login root: project root (`/home/ght/VBOS-Platform/VBOS-CMS` → FTP `/`)

Password: never commit. Load from (first match wins):

1. Env `VBX_FTP_PASS` / `FTP_PASS`
2. `.cursor/skills/deploy-vbx-cms/ftp.local.env`
3. Ask the user

Copy `ftp.env.example` → `ftp.local.env` and set `FTP_PASS`.

## When to run

- User says deploy / sync / upload / publish plugin or theme
- Default target: **both** (`all`) unless they name only `vbx-core` or `vbx-theme`

## Workflow

1. Confirm repo root contains `vbx-core/` and `vbx-theme/`.
2. Ensure credentials are available (env or `ftp.local.env`).
3. Run the deploy script from repo root:

```bash
# VBX plugin + theme
python3 .cursor/skills/deploy-vbx-cms/scripts/deploy.py --target all

# vbx-core only
python3 .cursor/skills/deploy-vbx-cms/scripts/deploy.py --target plugin

# gk-block-mcp only
python3 .cursor/skills/deploy-vbx-cms/scripts/deploy.py --target gk-block-mcp

# theme only
python3 .cursor/skills/deploy-vbx-cms/scripts/deploy.py --target theme

# preview without upload
python3 .cursor/skills/deploy-vbx-cms/scripts/deploy.py --target all --dry-run
```

4. Report: target(s), file count uploaded, any failures.
5. Reminder after first deploy: activate **VBX Core** + **VBX Theme** in WP Admin if not already active.

## Rules

- Use the script — do not hand-roll one-off FTP loops unless the script is broken.
- Do not upload `.DS_Store`, `.git`, `node_modules`, `*.zip`, or `ftp.local.env`.
- Do not delete remote files outside the target folder.
- Do not commit `ftp.local.env` or passwords (see repo `SETUP.md`).
- If FTP login or passive data channel fails, stop and report the error; do not switch to SFTP/FTPS.

## Verify (optional)

```bash
curl --ftp-pasv --user "$FTP_USER:$FTP_PASS" \
  "ftp://face-id.cloud:42121/wp_data/wp-content/plugins/vbx-core/" --list-only

curl --ftp-pasv --user "$FTP_USER:$FTP_PASS" \
  "ftp://face-id.cloud:42121/wp_data/wp-content/themes/vbx-theme/" --list-only
```
