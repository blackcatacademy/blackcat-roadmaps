# BlackCat Roadmaps Hub

Cross-ecosystem roadmap orchestrator. Tahle Stage 1 verze umí načíst konfigurační profily (pomocí `blackcat-config`), agregovat vlny/initiativy, provést bezpečnostní/integration checks proti `docs/GLOBAL-ROADMAP.md` a vyexportovat NDJSON pro orchestrátor či `blackcat-observability`.

## Stage 1 – Foundation deliverables
- 🔌 **Config loader** – `config/example.roadmaps.php` (profil + env/file resolvery) → `RoadmapConfig`.
- 🗂️ **Registry/API** – `RoadmapRegistry` + data classes `Roadmap`/`Initiative`.
- 🛠️ **CLI** – `bin/roadmaps` s příkazy `plan:list|show|export`, `checks:run`, `telemetry:*`, `config:dump`.
- 📊 **Telemetry** – NDJSON event log + Prometheus metriky (připraveno pro `blackcat-observability` ingest).
- ✅ **Security/Integration checks** – zajištění, že všechny závislosti existují, mají Stage ≥ 1 a jsou přítomné ve workspace.
- 🧪 **Tests** – `tests/SmokeTest.php` validuje načtení configu + export.

## Quickstart
```bash
# 1. Zkopíruj config nebo nastav BLACKCAT_ROADMAPS_CONFIG
cp config/example.roadmaps.php config/local.roadmaps.php

# 2. Uprav plány/initiativy/přenosy
$EDITOR config/local.roadmaps.php

# 3. Spusť CLI
php bin/roadmaps --config config/local.roadmaps.php plan:list
php bin/roadmaps --config config/local.roadmaps.php plan:export --output var/waves.ndjson
php bin/roadmaps --config config/local.roadmaps.php checks:run
```

## Config reference
- `config_profile` – volitelné napojení na `blackcat-config` profily (dotenv/env, secrets).
- `plans` – seznam vln (`id`, `stage`, `owners`, `dependencies`, `tags`, `initiatives`).
- `global_roadmap_file` – zdroj pravdy pro Stage hodnoty (default: `../../docs/GLOBAL-ROADMAP.md`).
- `telemetry` – cesty k NDJSON eventům a Prometheus souboru.
- `security` – pravidla pro tagy, minimální Stage dependency a povinné ownery.

## Telemetry / integrations
- Events → `var/telemetry.ndjson` (každý CLI příkaz = event).
- Prometheus counters → `var/metrics.prom` (scrapuje `blackcat-observability`).
- NDJSON export → `var/roadmaps.ndjson` (konzumují orchestrátor nebo AI agenti).

## Tests
Run smoke test (CLI používá stejnou autoload logiku):
```bash
php tests/SmokeTest.php
```

> Poznámka: CLI/testy vyžadují PHP 8.2+.
