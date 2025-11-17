# Roadmaps Hub – Tasks
Cross-repo coordination stack pro leadership/AI. Cílem je držet jediný zdroj pravdy (GLOBAL-ROADMAP.md → CLI/NDJSON export → observability/orchestrator).

## Stage 1 – Foundation ✅
- Config loader (`RoadmapConfig`) s profilem z `blackcat-config`.
- Roadmap registry/DTO (`Roadmap`, `Initiative`) + bezpečnostní checklist (`SecurityChecklist`).
- CLI `bin/roadmaps` – `plan:list`, `plan:show`, `plan:export`, `checks:run`, `telemetry:*`, `config:dump`.
- Telemetry emitter (NDJSON events + Prometheus counters) pro napojení na `blackcat-observability`.
- Smoke test (`tests/SmokeTest.php`) hlídá config/registry/export.

## Stage 2 – Automation Bridge
- Přímé webhook/API výstupy pro `blackcat-orchestrator` (trigger stage gates, release waves).
- CLI `plan:deploy` – generuje orchestrator manifesty a připravuje `blackcat-installer`.
- Contract tests pro import `ECOSYSTEM.md` + validaci cross-wave závislostí.

## Stage 3 – Insights & Dashboards
- Dashboards (`blackcat-insights`) čtoucí NDJSON export (progress score, owner heatmaps).
- AI summarizer – `blackcat-agent` plugin, který nabízí „co je zablokováno“ / „kdo je na tahu“.
- Telemetry enrichment (SLOs, adoption metrics z `blackcat-usage`/`blackcat-metrics`).

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-roadmaps services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed v `ECOSYSTEM.md`.
- Publish metrics/controls tak, aby observability, security a governance repa mohly reagovat automaticky.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-roadmaps stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
