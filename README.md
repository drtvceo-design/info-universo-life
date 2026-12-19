# `info-universo-life` · Nodo Padre de Red Web & IA (`Universo Life` · Consorcio Eleusis Ícono & Panacea Ícono)

Repositorio central de enrutamiento web, manifiestos para Inteligencia Artificial (`llms.txt` + endpoint REST `/wp-json/universolife/v1/network`) y gobernanza del ecosistema **Universo Life** conectado con los **20 portales activos** de **Inversiones y Servicios Eleusis Ícono S.A.** en Sucre, Bolivia.

- **Repositorio Oficial:** [https://github.com/drtvceo-design/info-universo-life.git](https://github.com/drtvceo-design/info-universo-life.git)
- **Propietario GitHub:** [github.com/drtvceo-design](https://github.com/drtvceo-design)
- **Repositorio Hermano de Gobernanza Multi-AVA (`v1.5.0`):** [eleusis-icono-SA](https://github.com/drtvceo-design/eleusis-icono-SA)
- **Portal Hub Central Activo:** [https://info.universolife.com/](https://info.universolife.com/)
- **Cortafuegos Activo (`ACTIVE_ZERO_MIX`):** `0` credenciales (`wp-config.php` y `.private/` bloqueados por `.gitignore` y hook `pre-commit`), `0` núcleo pesado de WordPress en Git, `0` referencias judiciales y exclusión estricta de dominios externos ajenos al Holding.

---

## 1. Jerarquía "Padre de Red" en `drtvceo-design`

```mermaid
graph TD
    GH["GitHub: drtvceo-design"] --> GOV["eleusis-icono-SA (Gobernanza Multi-AVA v1.5.0 + Colab v2.2)"]
    GH --> PADRE["info-universo-life (NODO PADRE DE RED WEB & IA)"]
    GH --> COD["REPOSITORIO-codigo (Microservicios & Multi-Cadena)"]

    PADRE --> REG["00_REGISTRO_PADRE_RED (consorcio_network_graph.json + llms.txt)"]
    PADRE --> N1["info.universolife.com (Hub Central AVA 24/7)"]
    PADRE --> N2["universolife.com (Plataforma Matriz)"]
    PADRE --> N3["index & api (Enrutador y Grafo JSON)"]
    PADRE --> N4["casa-red (Casared S.R.L. · RWA Sucre Cash Flow)"]

    REG -.-> V1["AVA-01 · Salud & Simulador 3D Fibonacci (drtapiavargas.com)"]
    REG -.-> V2["AVA-02 · Motor MUSA v2.8.2 (kuchiuyas.com · aislado)"]
    REG -.-> V3["AVA-03 · Biotecnología Alka-Vaser & Grafeno (panacea-icono.org / boliviachic.com)"]
    REG -.-> V4["AVA-04 · E-Commerce QR Multi-NIT (karapanza.in / eleusis-icono.com)"]
```

---

## 2. Arquitectura Societaria Integrada en el Grafo Maestro

1. **Matriz Estratégica:** **Inversiones y Servicios Eleusis Ícono S.A.** ([eleusis-icono.com](https://eleusis-icono.com/) · [universolife.com](https://universolife.com/)).
2. **Asociaciones Accidentales (Libro 15 SEPREC):**
   - **Asociación Accidental Eleusis Ícono** (`E.P. N° 116/2026`, `QR: 901A4BUK1U`).
   - **Asociación Accidental Panacea Ícono** (`E.P. N° 117/2026`, `QR: 7UX1K2IF0A`).
3. **Las 4 S.R.L. Asociadas (Régimen General SIAT-SIN):**
   - **Casared S.R.L.** (`NIT 474366027`, `QR: RGYC7EFWG7`) — Ingeniería patrimonial inmobiliaria y RWA ([casa-red.universolife.com](https://casa-red.universolife.com/)).
   - **El Centenial S.R.L.** (`NIT 471860025`, `QR: KTAA2YCNIA`) — Biotecnología `ALKA-VASER-2026`, Grafeno Boliviano, Ciencia de Datos e IA ([panacea-icono.org](https://panacea-icono.org/)).
   - **Bomgo Club S.R.L.** (`NIT 473564020`, `QR: VMNQ1r6dDz73`) — Hotelería médica postquirúrgica y hospitalidad ([boliviachic.com](https://boliviachic.com/)).
   - **Salar Opulenceliqours S.R.L.** (`NIT 514480025`, `QR: EKBB22LGVK`) — Destilería industrial, comercio exterior e insumos bioestéticos ([karapanza.in](https://karapanza.in/)).
4. **Separación Patrimonial de la 5ª Entidad Sanitaria Autónoma:** **Vaser Lipo Center S.R.L.** (`NIT 183728027`, `R.A. SEDES-CH N° 2/2025`), operadora quirúrgica independiente y ajena a las Asociaciones Accidentales.

---

## 3. Estructura del Monorepo

- `00_REGISTRO_PADRE_RED/consorcio_network_graph.json`: Grafo oficial del Consorcio consumido por `universolife-padre-red.php` y agentes IA.
- `00_REGISTRO_PADRE_RED/llms.txt`: Índice estandarizado para motores LLM y agentes MCP.
- `00_REGISTRO_PADRE_RED/GITHUB_PROFILE_README_drtvceo-design.md`: Portada ejecutiva lista para el perfil raíz `drtvceo-design` en GitHub.
- `nodos/info.universolife.com/mu-plugins/`:
  - `universolife-hardening.php`: Blindaje REST de usuarios y diseño interactivo del Hub Central AVA.
  - `universolife-padre-red.php`: Endpoint público `/wp-json/universolife/v1/network` + Schema.org `Organization` JSON-LD.
- `scripts/sync_pull_hostinger.sh`: Descarga solo código propio de los subdominios `universolife.com` vía SSH (`hostinger-drtapia`, puerto `65002`) sin traer `wp-config.php` ni core WP.
- `scripts/deploy_padre_red.sh`: Valida cortafuegos/PHP/JSON en `--dry-run` (por defecto) y despliega con `--execute`.
- `scripts/pre_commit_cortafuegos_y_secretos.sh`: Hook Git activo en `.git/hooks/pre-commit`.

---

## 4. Uso Rápido en Terminal

```bash
# 1. Auditar cortafuegos, JSON y sintaxis PHP (sin tocar servidor)
bash ./scripts/deploy_padre_red.sh --dry-run

# 2. Traer código propio de los subdominios universolife.com desde Hostinger
bash ./scripts/sync_pull_hostinger.sh

# 3. Publicar actualizaciones en Hostinger (bajo autorización expresa)
bash ./scripts/deploy_padre_red.sh --execute
```
