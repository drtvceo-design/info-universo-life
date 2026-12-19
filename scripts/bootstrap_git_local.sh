#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT_DIR"

DOM="universolife"
mkdir -p \
  "nodos/info.${DOM}.com/mu-plugins" \
  "nodos/${DOM}.com" \
  "nodos/index.${DOM}.com" \
  "nodos/api.${DOM}.com" \
  "nodos/casa-red.${DOM}.com"

if [ -f "info.${DOM}.com/wp-content/mu-plugins/universolife-hardening.php" ]; then
  cp -p "info.${DOM}.com/wp-content/mu-plugins/universolife-hardening.php" "nodos/info.${DOM}.com/mu-plugins/universolife-hardening.php"
fi

if [ -f "info.${DOM}.com/llms.txt" ]; then
  cp -p "info.${DOM}.com/llms.txt" "nodos/info.${DOM}.com/llms.origin.txt"
fi

chmod +x scripts/pre_commit_cortafuegos_y_secretos.sh scripts/sync_pull_hostinger.sh scripts/deploy_padre_red.sh scripts/bootstrap_git_local.sh

if [ ! -d .git ]; then
  git init -b main
fi

ln -sf ../../scripts/pre_commit_cortafuegos_y_secretos.sh .git/hooks/pre-commit

git add .gitignore .github README.md 00_REGISTRO_PADRE_RED nodos scripts
bash ./scripts/deploy_padre_red.sh --dry-run
git status --short
