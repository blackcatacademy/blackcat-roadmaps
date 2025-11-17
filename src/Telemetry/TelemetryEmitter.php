<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Telemetry;

use BlackCat\Roadmaps\Config\RoadmapConfig;

final class TelemetryEmitter
{
    private RoadmapConfig $config;
    /** @var array<string,int> */
    private array $counters = [];

    public function __construct(RoadmapConfig $config)
    {
        $this->config = $config;
        $this->bootstrapCounters();
    }

    public function increment(string $metric, int $value = 1): void
    {
        $this->counters[$metric] = ($this->counters[$metric] ?? 0) + $value;
        $this->persistMetrics();
    }

    /**
     * @param array<string,mixed> $payload
     */
    public function record(string $event, array $payload = []): void
    {
        $entry = array_merge(
            ['event' => $event, 'timestamp' => date(DATE_ATOM), 'component' => 'blackcat-roadmaps'],
            $payload
        );

        $file = $this->config->telemetryEventsFile();
        $this->ensureDirectory(dirname($file));
        file_put_contents($file, json_encode($entry, JSON_THROW_ON_ERROR) . PHP_EOL, FILE_APPEND);
    }

    /**
     * @return array<string,int>
     */
    public function counters(): array
    {
        return $this->counters;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function tailEvents(int $limit = 20): array
    {
        $file = $this->config->telemetryEventsFile();
        if (!is_file($file)) {
            return [];
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        $slice = array_slice($lines, -1 * $limit);
        $decoded = [];
        foreach ($slice as $line) {
            $decoded[] = json_decode($line, true, 512, JSON_THROW_ON_ERROR);
        }

        return $decoded;
    }

    private function persistMetrics(): void
    {
        $file = $this->config->telemetryPrometheusFile();
        $this->ensureDirectory(dirname($file));

        $lines = [];
        foreach ($this->counters as $name => $value) {
            $label = str_replace('-', '_', $name);
            $lines[] = sprintf('# HELP roadmaps_%s Command counter', $label);
            $lines[] = sprintf('# TYPE roadmaps_%s counter', $label);
            $lines[] = sprintf('roadmaps_%s %d', $label, $value);
        }

        file_put_contents($file, implode(PHP_EOL, $lines) . PHP_EOL);
    }

    private function bootstrapCounters(): void
    {
        $file = $this->config->telemetryPrometheusFile();
        if (!is_file($file)) {
            return;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'roadmaps_')) {
                [$metric, $value] = array_pad(explode(' ', $line), 2, null);
                if ($metric && $value !== null) {
                    $name = str_replace('roadmaps_', '', $metric);
                    $this->counters[$name] = (int) $value;
                }
            }
        }
    }

    private function ensureDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }
}
