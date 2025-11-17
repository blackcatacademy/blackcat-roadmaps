<?php

declare(strict_types=1);

return [
    'config_profile' => [
        'file' => dirname(__DIR__) . '/../blackcat-config/config/profiles.php',
        'environment' => 'development',
    ],
    'docs_dir' => __DIR__ . '/../docs',
    'export_file' => __DIR__ . '/../var/roadmaps.ndjson',
    'global_roadmap_file' => dirname(__DIR__, 2) . '/docs/GLOBAL-ROADMAP.md',
    'telemetry' => [
        'events_file' => __DIR__ . '/../var/telemetry.ndjson',
        'prometheus_file' => __DIR__ . '/../var/metrics.prom',
    ],
    'repository_root' => dirname(__DIR__, 2),
    'security' => [
        'required_tags' => ['core', 'compliance', 'ai', 'ops'],
        'allowed_tags' => ['core', 'compliance', 'ai', 'ops', 'frontend', 'governance'],
        'require_owners' => true,
        'min_dependency_stage' => 1,
    ],
    'plans' => [
        [
            'id' => 'wave-core',
            'name' => 'Wave A – Core Platform',
            'stage' => 1,
            'owners' => ['platform@blackcat'],
            'dependencies' => ['blackcat-data', 'blackcat-analytics', 'blackcat-usage', 'blackcat-orchestrator'],
            'tags' => ['core', 'ops'],
            'initiatives' => [
                [
                    'id' => 'db-foundation',
                    'title' => 'Database + orchestrator foundation telemetry',
                    'status' => 'in-progress',
                    'window' => 'Q1',
                    'dependencies' => ['blackcat-data', 'blackcat-orchestrator'],
                ],
                [
                    'id' => 'observability-bridge',
                    'title' => 'Route signals through blackcat-observability',
                    'status' => 'planned',
                    'window' => 'Q1',
                    'dependencies' => ['blackcat-observability'],
                ],
            ],
        ],
        [
            'id' => 'wave-security',
            'name' => 'Wave B – Security & Compliance',
            'stage' => 1,
            'owners' => ['secops@blackcat'],
            'dependencies' => ['blackcat-compliance', 'blackcat-security', 'blackcat-hsm'],
            'tags' => ['compliance', 'ops'],
            'initiatives' => [
                [
                    'id' => 'compliance-hooks',
                    'title' => 'Compliance feed pipelines wired to governance',
                    'status' => 'planned',
                    'window' => 'Q2',
                    'dependencies' => ['blackcat-compliance'],
                ],
                [
                    'id' => 'hsm-coverage',
                    'title' => 'Map HSM controls across waves',
                    'status' => 'planned',
                    'window' => 'Q2',
                    'dependencies' => ['blackcat-hsm'],
                ],
            ],
        ],
        [
            'id' => 'wave-ai',
            'name' => 'Wave C – AI + Insights',
            'stage' => 1,
            'owners' => ['ai@blackcat'],
            'dependencies' => ['blackcat-analytics', 'blackcat-usage', 'blackcat-metrics'],
            'tags' => ['ai', 'core'],
            'initiatives' => [
                [
                    'id' => 'insights-loop',
                    'title' => 'Feedback loop into AI playbooks',
                    'status' => 'planned',
                    'window' => 'Q3',
                    'dependencies' => ['blackcat-analytics', 'blackcat-usage'],
                ],
            ],
        ],
    ],
];
