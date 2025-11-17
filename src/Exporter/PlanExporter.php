<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Exporter;

use BlackCat\Roadmaps\Config\RoadmapConfig;
use BlackCat\Roadmaps\Integration\GlobalRoadmapStatus;
use BlackCat\Roadmaps\Roadmap\Roadmap;
use BlackCat\Roadmaps\Roadmap\RoadmapRegistry;

final class PlanExporter
{
    private RoadmapRegistry $registry;
    private GlobalRoadmapStatus $status;
    private RoadmapConfig $config;

    public function __construct(RoadmapRegistry $registry, GlobalRoadmapStatus $status, RoadmapConfig $config)
    {
        $this->registry = $registry;
        $this->status = $status;
        $this->config = $config;
    }

    public function export(?string $target = null): string
    {
        $path = $target ?? $this->config->exportFile();
        $this->ensureDirectory(dirname($path));
        $handle = fopen($path, 'w');
        if ($handle === false) {
            throw new \RuntimeException("Unable to write export file {$path}");
        }

        foreach ($this->registry->all() as $plan) {
            fwrite($handle, json_encode($this->exportPlan($plan), JSON_THROW_ON_ERROR) . PHP_EOL);
        }

        fclose($handle);
        return $path;
    }

    /**
     * @return array<string,mixed>
     */
    private function exportPlan(Roadmap $plan): array
    {
        $dependencies = [];
        foreach ($plan->dependencies() as $repo) {
            $dependencies[] = [
                'repo' => $repo,
                'stage' => $this->status->stageOf($repo),
                'status' => $this->status->statusOf($repo),
                'notes' => $this->status->notesOf($repo),
            ];
        }

        $completed = 0;
        foreach ($plan->initiatives() as $initiative) {
            if ($initiative->status() === 'done') {
                $completed++;
            }
        }
        $initiatives = array_map(static fn ($initiative) => $initiative->toArray(), $plan->initiatives());
        $total = max(count($plan->initiatives()), 1);
        $progress = $completed / $total;

        return [
            'id' => $plan->id(),
            'name' => $plan->name(),
            'stage' => $plan->stage(),
            'owners' => $plan->owners(),
            'dependencies' => $dependencies,
            'tags' => $plan->tags(),
            'initiatives' => $initiatives,
            'progress_score' => round(($progress + ($plan->stage() / 5)), 3),
        ];
    }

    private function ensureDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
    }
}
