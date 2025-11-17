<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps;

/**
 * Auto-generated descriptor stub to anchor blackcat-roadmaps source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-roadmaps';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Macro roadmap hub.',
            'integrations' => 'Aggregates stages from each repo for leadership/AI planning.',
            'status' => 'bootstrap',
        ];
    }
}
