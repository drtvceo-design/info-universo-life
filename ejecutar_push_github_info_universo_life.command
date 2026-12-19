#!/usr/bin/env bash
set -euo pipefail

echo "==================================================================="
echo " PUSH & ESPEJO FRÍO · NODO PADRE DE RED (info-universo-life v1.5.0)"
echo "==================================================================="

cd "/Users/kuchimac/Desktop/info-universo"

echo ""
echo "[1/3] Auditando cortafuegos, sintaxis PHP y grafo JSON..."
bash ./scripts/deploy_padre_red.sh --dry-run

echo ""
echo "[2/3] Publicando en GitHub (drtvceo-design/info-universo-life.git)..."
git push -u origin main --tags

GFORCE_BARE="/Volumes/G_FORCE_4TB/03_ARCHIVO_FRIO_LIBERACION_MEMORIA_MAC/REPOSITORIOS_GIT_HOLDING_ELEUSIS/info-universo-life.git"
if [ -d "/Volumes/G_FORCE_4TB/03_ARCHIVO_FRIO_LIBERACION_MEMORIA_MAC/REPOSITORIOS_GIT_HOLDING_ELEUSIS" ]; then
  echo ""
  echo "[3/3] Sincronizando espejo bare en G_FORCE_4TB..."
  if [ ! -d "$GFORCE_BARE" ]; then
    git init --bare "$GFORCE_BARE"
  fi
  if ! git remote | grep -q '^gforce$'; then
    git remote add gforce "$GFORCE_BARE"
  else
    git remote set-url gforce "$GFORCE_BARE"
  fi
  git push gforce main --tags
  echo "  -> Espejo bare G_FORCE_4TB sincronizado."
else
  echo ""
  echo "[3/3] G_FORCE_4TB no está montado en este momento (se sincronizará al conectarlo)."
fi

echo ""
echo "✅ NODO PADRE DE RED v1.5.0 PUBLICADO EN GITHUB."
