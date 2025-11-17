<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Integration;

final class GlobalRoadmapStatus
{
    /** @var array<string,array{stage:int,status:string,notes:string}> */
    private array $repos;

    /**
     * @param array<string,array{stage:int,status:string,notes:string}> $repos
     */
    private function __construct(array $repos)
    {
        $this->repos = $repos;
    }

    public static function fromFile(string $path): self
    {
        $contents = is_file($path) ? (string) file_get_contents($path) : '';
        $repos = [];
        foreach (preg_split('/\r?\n/', $contents) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match('/^\|\s*(blackcat-[^|]+)\s*\|\s*Stage\D*?(\d+)\s*\|\s*([^|]+)\|\s*(.+)\|$/u', $line, $match)) {
                $repos[$match[1]] = [
                    'stage' => (int) $match[2],
                    'status' => trim($match[3]),
                    'notes' => trim($match[4]),
                ];
            }
        }

        return new self($repos);
    }

    public function has(string $repo): bool
    {
        return isset($this->repos[$repo]);
    }

    public function stageOf(string $repo): int
    {
        return $this->repos[$repo]['stage'] ?? 0;
    }

    public function statusOf(string $repo): string
    {
        return $this->repos[$repo]['status'] ?? 'Unknown';
    }

    public function notesOf(string $repo): string
    {
        return $this->repos[$repo]['notes'] ?? '';
    }

    /**
     * @return array<string,array{stage:int,status:string,notes:string}>
     */
    public function all(): array
    {
        return $this->repos;
    }
}
