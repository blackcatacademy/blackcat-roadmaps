# Roadmaps Hub — Tasks

Cross-repo coordination stack for leadership/AI. The goal is to keep a single source of truth (`docs/GLOBAL-ROADMAP.md` → CLI/NDJSON export → observability/orchestrator).

## Stage 1 — Foundation ✅
- Config loader (`RoadmapConfig`) with profiles from `blackcat-config`.
- Roadmap registry/DTO (`Roadmap`, `Initiative`) + security checklist (`SecurityChecklist`).
- CLI `bin/roadmaps`: `plan:list`, `plan:show`, `plan:export`, `checks:run`, `telemetry:*`, `config:dump`.
- Telemetry emitter (NDJSON events + Prometheus counters) wired into `blackcat-observability`.
- Smoke test (`tests/SmokeTest.php`) validates config/registry/export.

## Stage 2 — Automation Bridge
- Webhook/API outputs for `blackcat-orchestrator` (trigger stage gates, release waves).
- CLI `plan:deploy` generates orchestrator manifests and prepares `blackcat-installer`.
- Contract tests import `ECOSYSTEM.md` and validate cross-wave dependencies.

## Stage 3 — Insights & Dashboards
- Dashboards (`blackcat-insights`) reading NDJSON exports (progress score, owner heatmaps).
- AI summarizer: `blackcat-agent` plugin that answers “what is blocked” / “who is next”.
- Telemetry enrichment (SLOs, adoption metrics from `blackcat-usage`/`blackcat-metrics`).

## Stage 4 — Cross-Ecosystem Automation
- Wire blackcat-roadmaps services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in `ECOSYSTEM.md`.
- Publish metrics/controls so observability, security, and governance repos can react automatically.

## Stage 5 — Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-roadmaps stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
