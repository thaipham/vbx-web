#!/usr/bin/env python3
"""Deploy vbx-core / vbx-theme to VBOS CMS via plain FTP (passive)."""

from __future__ import annotations

import argparse
import ftplib
import os
import sys
from pathlib import Path

SKIP_NAMES = {
    ".DS_Store",
    ".git",
    ".gitignore",
    ".cursor",
    "node_modules",
    "__pycache__",
    "ftp.local.env",
}
SKIP_SUFFIXES = {".zip", ".pyc"}

TARGETS = {
    "plugin": {
        "local": "vbx-core",
        "remote": "/wp_data/wp-content/plugins/vbx-core",
    },
    "vbx-core": {
        "local": "vbx-core",
        "remote": "/wp_data/wp-content/plugins/vbx-core",
    },
    "gk-block-mcp": {
        "local": "gk-block-mcp",
        "remote": "/wp_data/wp-content/plugins/gk-block-mcp",
    },
    "theme": {
        "local": "vbx-theme",
        "remote": "/wp_data/wp-content/themes/vbx-theme",
    },
    "vbx-theme": {
        "local": "vbx-theme",
        "remote": "/wp_data/wp-content/themes/vbx-theme",
    },
}

# "all" still means VBX core packages only
ALL_TARGETS = ("plugin", "theme")


def skill_dir() -> Path:
    return Path(__file__).resolve().parents[1]


def repo_root() -> Path:
    # scripts/ -> deploy-vbx-cms/ -> skills/ -> .cursor/ -> repo
    return Path(__file__).resolve().parents[4]


def load_env() -> dict[str, str]:
    env: dict[str, str] = {}
    local_env = skill_dir() / "ftp.local.env"
    if local_env.is_file():
        for line in local_env.read_text(encoding="utf-8").splitlines():
            line = line.strip()
            if not line or line.startswith("#") or "=" not in line:
                continue
            key, value = line.split("=", 1)
            env[key.strip()] = value.strip().strip('"').strip("'")

    # Process env overrides file
    for key in ("FTP_HOST", "FTP_PORT", "FTP_USER", "FTP_PASS", "FTP_PASSIVE"):
        if os.environ.get(key):
            env[key] = os.environ[key]
    if os.environ.get("VBX_FTP_PASS"):
        env["FTP_PASS"] = os.environ["VBX_FTP_PASS"]

    missing = [k for k in ("FTP_HOST", "FTP_PORT", "FTP_USER", "FTP_PASS") if not env.get(k)]
    if missing:
        raise SystemExit(
            "Missing FTP config: "
            + ", ".join(missing)
            + f"\nSet env vars or create {local_env}"
        )
    return env


def should_skip(path: Path) -> bool:
    if path.name in SKIP_NAMES:
        return True
    if path.suffix.lower() in SKIP_SUFFIXES:
        return True
    return False


def collect_files(local_dir: Path) -> list[Path]:
    files: list[Path] = []
    for path in sorted(local_dir.rglob("*")):
        if should_skip(path):
            continue
        if any(part in SKIP_NAMES for part in path.parts):
            continue
        if path.is_file():
            files.append(path)
    return files


def ensure_remote_dirs(
    ftp: ftplib.FTP,
    remote_dir: str,
    known: set[str] | None = None,
) -> None:
    parts = [p for p in remote_dir.split("/") if p]
    path = ""
    for part in parts:
        path += "/" + part
        if known is not None and path in known:
            continue
        try:
            ftp.cwd(path)
        except ftplib.error_perm:
            try:
                ftp.mkd(path)
            except ftplib.error_perm as exc:
                # Race / already exists
                try:
                    ftp.cwd(path)
                except ftplib.error_perm:
                    raise RuntimeError(f"Cannot create remote dir {path}: {exc}") from exc
        if known is not None:
            known.add(path)


def upload_target(
    ftp: ftplib.FTP | None,
    root: Path,
    target_key: str,
    dry_run: bool,
) -> tuple[int, int]:
    spec = TARGETS[target_key]
    local_dir = root / spec["local"]
    remote_base = spec["remote"]

    if not local_dir.is_dir():
        raise SystemExit(f"Local folder missing: {local_dir}")

    files = collect_files(local_dir)
    print(f"[{target_key}] {local_dir} → {remote_base} ({len(files)} files)")

    if dry_run:
        for f in files:
            rel = f.relative_to(local_dir).as_posix()
            print(f"  dry-run  {remote_base}/{rel}")
        return len(files), 0

    if ftp is None:
        raise SystemExit("FTP connection required for upload")

    known_dirs: set[str] = set()
    ensure_remote_dirs(ftp, remote_base, known_dirs)
    uploaded = 0
    failed = 0
    progress_every = 25 if len(files) > 50 else 1

    for f in files:
        rel = f.relative_to(local_dir).as_posix()
        remote_path = f"{remote_base}/{rel}"
        remote_parent = remote_path.rsplit("/", 1)[0]
        try:
            ensure_remote_dirs(ftp, remote_parent, known_dirs)
            with f.open("rb") as fh:
                ftp.storbinary(f"STOR {remote_path}", fh)
            uploaded += 1
            if progress_every == 1 or uploaded % progress_every == 0 or uploaded == len(files):
                print(f"  ok  [{uploaded}/{len(files)}] {rel}")
        except Exception as exc:  # noqa: BLE001 - report per-file and continue
            failed += 1
            print(f"  FAIL  {rel}: {exc}", file=sys.stderr)

    return uploaded, failed


def connect(env: dict[str, str]) -> ftplib.FTP:
    host = env["FTP_HOST"]
    port = int(env["FTP_PORT"])
    user = env["FTP_USER"]
    password = env["FTP_PASS"]
    passive = env.get("FTP_PASSIVE", "1") not in {"0", "false", "False", "no"}

    ftp = ftplib.FTP()
    ftp.connect(host, port, timeout=30)
    ftp.login(user, password)
    ftp.set_pasv(passive)
    # Prefer binary for assets
    ftp.voidcmd("TYPE I")
    print(f"Connected FTP {host}:{port} as {user} (passive={passive})")
    print(f"PWD: {ftp.pwd()}")
    return ftp


def main() -> int:
    parser = argparse.ArgumentParser(description="Deploy VBX plugin/theme over plain FTP")
    parser.add_argument(
        "--target",
        choices=("all", *TARGETS.keys()),
        default="all",
        help="What to deploy (default: all = vbx-core + vbx-theme)",
    )
    parser.add_argument("--dry-run", action="store_true", help="List files without uploading")
    args = parser.parse_args()

    root = repo_root()
    os.chdir(root)
    env = load_env()

    keys = list(ALL_TARGETS) if args.target == "all" else [args.target]
    total_up = 0
    total_fail = 0

    ftp = None
    try:
        if not args.dry_run:
            ftp = connect(env)
        for key in keys:
            up, fail = upload_target(ftp, root, key, args.dry_run)
            total_up += up
            total_fail += fail
    finally:
        if ftp is not None:
            try:
                ftp.quit()
            except Exception:  # noqa: BLE001
                ftp.close()

    mode = "dry-run" if args.dry_run else "uploaded"
    print(f"Done: {mode}={total_up}, failed={total_fail}")
    return 1 if total_fail else 0


if __name__ == "__main__":
    raise SystemExit(main())
