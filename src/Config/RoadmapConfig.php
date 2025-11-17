<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Config;

use InvalidArgumentException;

final class RoadmapConfig
{
    /** @var array<string,mixed> */
    private array $payload;
    private string $configDir;

    /**
     * @param array<string,mixed> $payload
     */
    private function __construct(array $payload, string $configDir)
    {
        $this->payload = $payload;
        $this->configDir = $configDir;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Roadmaps config missing: {$path}");
        }

        $payload = require $path;
        if (!is_array($payload)) {
            throw new InvalidArgumentException('Roadmaps config must return array');
        }

        $profileEnv = self::loadProfileEnv($payload);
        $resolved = self::resolve($payload, $profileEnv);

        return new self($resolved, dirname($path));
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function planDefinitions(): array
    {
        $plans = $this->payload['plans'] ?? [];
        return is_array($plans) ? $plans : [];
    }

    public function docsDir(): string
    {
        $path = $this->payload['docs_dir'] ?? ($this->configDir . '/../docs');
        return (string) $path;
    }

    public function exportFile(): string
    {
        $path = $this->payload['export_file'] ?? ($this->configDir . '/../var/roadmaps.ndjson');
        return (string) $path;
    }

    public function globalRoadmapFile(): string
    {
        $path = $this->payload['global_roadmap_file'] ?? (dirname($this->configDir, 2) . '/docs/GLOBAL-ROADMAP.md');
        return (string) $path;
    }

    public function telemetryEventsFile(): string
    {
        $telemetry = $this->payload['telemetry']['events_file'] ?? ($this->configDir . '/../var/telemetry.ndjson');
        return (string) $telemetry;
    }

    public function telemetryPrometheusFile(): string
    {
        $telemetry = $this->payload['telemetry']['prometheus_file'] ?? ($this->configDir . '/../var/metrics.prom');
        return (string) $telemetry;
    }

    public function repositoryRoot(): string
    {
        $path = $this->payload['repository_root'] ?? dirname($this->configDir, 2);
        return rtrim((string) $path, DIRECTORY_SEPARATOR);
    }

    /**
     * @return array<string,mixed>
     */
    public function securityRules(): array
    {
        $rules = $this->payload['security'] ?? [];
        return is_array($rules) ? $rules : [];
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolve(mixed $value, array $profileEnv): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $match)) {
                $key = $match[1];
                return $profileEnv[$key] ?? getenv($key) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $match)) {
                $file = $match[1];
                return is_file($file) ? trim((string) file_get_contents($file)) : '';
            }

            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolve($inner, $profileEnv);
            }
            return $resolved;
        }

        return $value;
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,string>
     */
    private static function loadProfileEnv(array $payload): array
    {
        $profile = $payload['config_profile'] ?? null;
        if (!is_array($profile)) {
            return [];
        }

        $file = $profile['file'] ?? null;
        if (!is_string($file) || !is_file($file)) {
            return [];
        }

        $targetEnv = $profile['environment'] ?? null;
        $targetName = $profile['name'] ?? null;

        $autoload = dirname(__DIR__, 3) . '/blackcat-config/src/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }

        if (class_exists('\\BlackCat\\Config\\Config\\ProfileConfig')) {
            $profiles = \BlackCat\Config\Config\ProfileConfig::fromFile($file)->profiles();
            foreach ($profiles as $configProfile) {
                $match = ($targetName && $configProfile->name() === $targetName)
                    || ($targetEnv && $configProfile->environment() === $targetEnv);
                if ($match) {
                    return $configProfile->env();
                }
            }
        }

        $raw = require $file;
        if (!is_array($raw)) {
            return [];
        }

        foreach ($raw as $candidate) {
            $match = ($targetName && ($candidate['name'] ?? null) === $targetName)
                || ($targetEnv && ($candidate['environment'] ?? null) === $targetEnv);
            if ($match) {
                $env = $candidate['env'] ?? [];
                return is_array($env) ? $env : [];
            }
        }

        return [];
    }
}
