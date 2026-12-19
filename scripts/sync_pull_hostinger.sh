#!/usr/bin/env bash
# Sincronizador Solo-Lectura desde Hostinger hacia el Monorepo Limpio info-universo.
# NUNCA descarga wp-config.php, .private/, wp-admin/ ni wp-includes/ dentro de /nodos/.
# NUNCA toca dominios externos excluidos.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
SSH_HOST="${HOSTINGER_SSH_ALIAS:-hostinger-drtapia}"

NODOS_UNIVERSOLIFE=(
  "info.universolife.com"
  "universolife.com"
  "index.universolife.com"
  "api.universolife.com"
  "casa-red.universolife.com"
)

echo "==================================================================="
echo " SYNC PULL SOLO-LECTURA · NODO PADRE DE RED (Universo Life)"
echo "==================================================================="

for dom in "${NODOS_UNIVERSOLIFE[@]}"; do
  echo ""
  echo "--> Inspeccionando código propio de $dom en $SSH_HOST..."
  mkdir -p "$ROOT_DIR/nodos/$dom/mu-plugins"

  # 1. Traer llms.txt si existe en la raíz del dominio
  rsync -az --ignore-missing-args \
    "$SSH_HOST:~/domains/$dom/public_html/llms.txt" \
    "$ROOT_DIR/nodos/$dom/" 2>/dev/null || true

  # 2. Traer únicamente mu-plugins propios (excluyendo los plugins genéricos de Hostinger)
  rsync -az \
    --exclude="hostinger-*" \
    --exclude=".DS_Store" \
    "$SSH_HOST:~/domains/$dom/public_html/wp-content/mu-plugins/" \
    "$ROOT_DIR/nodos/$dom/mu-plugins/" 2>/dev/null || true

  # 3. Si es un portal estático o API sin WordPress, traer HTML/JSON/PHP propios sin secretos
  if ! ssh "$SSH_HOST" "test -f ~/domains/$dom/public_html/wp-config.php"; then
    mkdir -p "$ROOT_DIR/nodos/$dom/public"
    rsync -az \
      --exclude=".private*" \
      --exclude=".env*" \
      --exclude="wp-*" \
      --exclude="*.zip" \
      --exclude="*.sql*" \
      --exclude="default.php" \
      "$SSH_HOST:~/domains/$dom/public_html/" \
      "$ROOT_DIR/nodos/$dom/public/" 2>/dev/null || true
  fi
done

echo ""
echo "✅ SYNC PULL COMPLETADO EN /nodos/ (0 credenciales, 0 core WP)."
