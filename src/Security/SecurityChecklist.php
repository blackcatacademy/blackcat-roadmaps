<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Security;

use BlackCat\Roadmaps\Config\RoadmapConfig;
use BlackCat\Roadmaps\Integration\GlobalRoadmapStatus;
use BlackCat\Roadmaps\Roadmap\RoadmapRegistry;

final class SecurityChecklist
{
    private RoadmapConfig $config;
    private GlobalRoadmapStatus $status;

    public function __construct(RoadmapConfig $config, GlobalRoadmapStatus $status)
    {
        $this->config = $config;
        $this->status = $status;
    }

    /**
     * @return string[]
     */
    public function run(RoadmapRegistry $registry): array
    {
        $violations = [];
        $rules = $this->config->securityRules();
        $requiredTags = array_map('strval', $rules['required_tags'] ?? []);
        $allowedTags = array_map('strval', $rules['allowed_tags'] ?? []);
        $requireOwners = (bool) ($rules['require_owners'] ?? true);
        $minStage = (int) ($rules['min_dependency_stage'] ?? 1);

        foreach ($registry->all() as $plan) {
            if ($requireOwners && $plan->owners() === []) {
                $violations[] = sprintf('Plan %s has no owners defined', $plan->id());
            }

            if ($requiredTags !== [] && count(array_intersect($requiredTags, $plan->tags())) === 0) {
                $violations[] = sprintf(
                    'Plan %s is missing required tags (needs one of %s)',
                    $plan->id(),
                    implode(',', $requiredTags)
                );
            }

            if ($allowedTags !== []) {
                $unknown = array_diff($plan->tags(), $allowedTags);
                if ($unknown !== []) {
                    $violations[] = sprintf(
                        'Plan %s uses unsupported tags: %s',
                        $plan->id(),
                        implode(',', $unknown)
                    );
                }
            }

            foreach ($plan->dependencies() as $repo) {
                if (!$this->status->has($repo)) {
                    $violations[] = sprintf('Plan %s references unknown repo %s', $plan->id(), $repo);
                    continue;
                }

                $stage = $this->status->stageOf($repo);
                if ($stage < $minStage) {
                    $violations[] = sprintf(
                        'Plan %s depends on %s (Stage %d < required Stage %d)',
                        $plan->id(),
                        $repo,
                        $stage,
                        $minStage
                    );
                }

                $path = $this->config->repositoryRoot() . '/' . $repo;
                if (!is_dir($path)) {
                    $violations[] = sprintf('Plan %s dependency %s missing directory at %s', $plan->id(), $repo, $path);
                }
            }
        }

        return $violations;
    }
}
