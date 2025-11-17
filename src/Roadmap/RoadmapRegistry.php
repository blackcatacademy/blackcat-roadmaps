<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Roadmap;

use BlackCat\Roadmaps\Config\RoadmapConfig;
use InvalidArgumentException;

final class RoadmapRegistry
{
    /** @var array<string,Roadmap> */
    private array $plans;

    /**
     * @param array<string,Roadmap> $plans
     */
    private function __construct(array $plans)
    {
        $this->plans = $plans;
    }

    public static function boot(RoadmapConfig $config): self
    {
        $plans = [];
        foreach ($config->planDefinitions() as $definition) {
            if (!is_array($definition)) {
                continue;
            }
            $roadmap = Roadmap::fromArray($definition);
            $plans[$roadmap->id()] = $roadmap;
        }

        return new self($plans);
    }

    /**
     * @return Roadmap[]
     */
    public function all(): array
    {
        return array_values($this->plans);
    }

    public function get(string $id): Roadmap
    {
        if (!isset($this->plans[$id])) {
            throw new InvalidArgumentException("Unknown roadmap {$id}");
        }

        return $this->plans[$id];
    }
}
