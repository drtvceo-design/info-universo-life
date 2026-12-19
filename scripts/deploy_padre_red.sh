#!/usr/bin/env bash
# Despliegue controlado del Nodo Padre de Red hacia Hostinger.
# Por defecto corre en --dry-run (0 cambios remotos). Requiere --execute bajo autorización expresa.
# NUNCA sobreescribe wp-config.php ni toca dominios externos excluidos.
set -euo pipefail

MODE="${1:---dry-run}"
ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
SSH_HOST="${HOSTINGER_SSH_ALIAS:-hostinger-drtapia}"
REMOTE_DOMAIN="info.universolife.com"
REMOTE_INFO="/home/u485132360/domains/${REMOTE_DOMAIN}/public_html"

if [ "$MODE" != "--dry-run" ] && [ "$MODE" != "--execute" ]; then
  echo "Uso: $0 [--dry-run | --execute]"
  exit 1
fi

echo "=== [1/3] VALIDACIÓN LOCAL DE SINTAXIS PHP, JSON Y CORTAFUEGOS ==="
bash "$ROOT_DIR/scripts/pre_commit_cortafuegos_y_secretos.sh"
python3 -m json.tool "$ROOT_DIR/00_REGISTRO_PADRE_RED/consorcio_network_graph.json" >/dev/null
echo "JSON_GRAPH_OK"

if command -v php >/dev/null 2>&1; then
  find "$ROOT_DIR/nodos" -name "*.php" -print0 | xargs -0 -n1 php -l >/dev/null
  echo "PHP_SYNTAX_OK"
fi

if [ "$MODE" = "--dry-run" ]; then
  echo ""
  echo "=== [2/3] DRY-RUN COMPLETADO (0 CAMBIOS EN HOSTINGER) ==="
  echo "Archivos listos para publicar con '$0 --execute':"
  echo "  -> $ROOT_DIR/00_REGISTRO_PADRE_RED/llms.txt -> $SSH_HOST:$REMOTE_INFO/llms.txt"
  echo "  -> $ROOT_DIR/00_REGISTRO_PADRE_RED/consorcio_network_graph.json -> $SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/consorcio_network_graph.json"
  echo "  -> $ROOT_DIR/nodos/info.universolife.com/mu-plugins/universolife-hardening.php -> $SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/universolife-hardening.php"
  echo "  -> $ROOT_DIR/nodos/info.universolife.com/mu-plugins/universolife-padre-red.php -> $SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/universolife-padre-red.php"
  exit 0
fi

echo "=== [2/3] PUBLICANDO NODO PADRE EN HOSTINGER ($SSH_HOST) ==="
rsync -az "$ROOT_DIR/00_REGISTRO_PADRE_RED/llms.txt" "$SSH_HOST:$REMOTE_INFO/llms.txt"
rsync -az "$ROOT_DIR/00_REGISTRO_PADRE_RED/consorcio_network_graph.json" "$SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/consorcio_network_graph.json"
rsync -az "$ROOT_DIR/nodos/info.universolife.com/mu-plugins/universolife-hardening.php" "$SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/universolife-hardening.php"
rsync -az "$ROOT_DIR/nodos/info.universolife.com/mu-plugins/universolife-padre-red.php" "$SSH_HOST:$REMOTE_INFO/wp-content/mu-plugins/universolife-padre-red.php"

echo "=== [3/3] VERIFICANDO RESPUESTA EN VIVO ==="
curl -sSIL "https://info.universolife.com/" | head -n 5
echo "✅ NODO PADRE DE RED DESPLEGADO."
