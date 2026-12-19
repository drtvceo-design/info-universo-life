#!/usr/bin/env bash
# Hook Pre-Commit: Cortafuegos de Aislamiento y Bloqueo de Secretos — Nodo Padre de Red (info-universo)
set -euo pipefail

PY_BIN="$(command -v python3)"
TARGET_ROOT="$("$PY_BIN" -c 'import os, sys; print(os.path.dirname(os.path.dirname(os.path.realpath(sys.argv[1]))))' "$0")"

"$PY_BIN" - "$TARGET_ROOT" << 'PY'
import os, re, sys, subprocess

root = sys.argv[1]

# Solo auditamos archivos rastreados o en staging de Git para ignorar volcados locales excluidos en .gitignore
proc = subprocess.run(["git", "-C", root, "ls-files", "--cached", "--others", "--exclude-standard"], capture_output=True, text=True, check=True)
tracked_files = [line.strip() for line in proc.stdout.splitlines() if line.strip()]

secret_regexes = [
    r"AIza[0-9A-Za-z_-]{10,}",
    r"BEGIN [A-Z ]*PRIVATE KEY",
    r"ghp_[0-9A-Za-z]{20,}",
    r"github_pat_[0-9A-Za-z_]{20,}",
    r"client_secret_[0-9]{5,}",
    r"DB_PASSWORD",
    r"AUTH_KEY",
    r"SECURE_AUTH_KEY",
]
forbidden_terms = [
    "00_DESPACHO_UNICO_TODOS_LOS_CASOS",
    "10147359",
    "10209417",
    "10172236",
    "10169733",
    "10110331",
    "10140091",
    "10137920",
    "10137921",
]
forbidden_filenames = {"wp-config.php", ".litespeed_conf.php", "config.json"}

errors = []
for rel in tracked_files:
    fn = os.path.basename(rel)
    if fn in forbidden_filenames or "/.private/" in f"/{rel}":
        errors.append(f"ARCHIVO_PROHIBIDO_EN_GIT: {rel}")
        continue
    if fn.startswith("Icon") or fn == ".DS_Store":
        continue
    if fn.endswith((".png", ".jpg", ".webp", ".mp3", ".m4a", ".wav", ".mp4", ".zip", ".db", ".sqlite")):
        continue
    fp = os.path.join(root, rel)
    if not os.path.isfile(fp):
        continue
    txt = open(fp, encoding="utf-8", errors="ignore").read()
    for rx in secret_regexes:
        if rel == "scripts/pre_commit_cortafuegos_y_secretos.sh":
            continue
        if re.search(rx, txt):
            errors.append(f"SECRETO_DETECTADO en {rel}: {rx}")
    for term in forbidden_terms:
        if rel == "scripts/pre_commit_cortafuegos_y_secretos.sh":
            continue
        if term.lower() in txt.lower():
            errors.append(f"TERMINO_RESTRINGIDO en {rel}: {term}")

if errors:
    print("HOOK PRE-COMMIT BLOQUEADO (NODO PADRE DE RED):")
    for e in errors:
        print(" -", e)
    sys.exit(1)

print(f"HOOK_CORTAFUEGOS_OK: {len(tracked_files)} archivos limpios (0 secretos, 0 wp-config, 0 datos judiciales).")
PY
