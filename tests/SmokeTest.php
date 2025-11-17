<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Roadmaps\Config\RoadmapConfig;
use BlackCat\Roadmaps\Exporter\PlanExporter;
use BlackCat\Roadmaps\Integration\GlobalRoadmapStatus;
use BlackCat\Roadmaps\Roadmap\RoadmapRegistry;
use BlackCat\Roadmaps\Security\SecurityChecklist;

$config = RoadmapConfig::fromFile(__DIR__ . '/../config/example.roadmaps.php');
$registry = RoadmapRegistry::boot($config);
assert(count($registry->all()) >= 1);

$status = GlobalRoadmapStatus::fromFile($config->globalRoadmapFile());
$checklist = new SecurityChecklist($config, $status);
assert([] === $checklist->run($registry));

$exporter = new PlanExporter($registry, $status, $config);
$path = $exporter->export($config->exportFile());
assert(is_file($path));

echo "Roadmaps smoke test ok\n";
