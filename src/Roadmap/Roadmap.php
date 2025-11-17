<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Roadmap;

use InvalidArgumentException;

final class Roadmap
{
    private string $id;
    private string $name;
    private int $stage;
    /** @var string[] */
    private array $owners;
    /** @var string[] */
    private array $dependencies;
    /** @var string[] */
    private array $tags;
    /** @var Initiative[] */
    private array $initiatives;

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $id = (string) ($payload['id'] ?? '');
        if ($id === '') {
            throw new InvalidArgumentException('Roadmap must define id');
        }

        $roadmap = new self();
        $roadmap->id = $id;
        $roadmap->name = (string) ($payload['name'] ?? $id);
        $roadmap->stage = (int) ($payload['stage'] ?? 0);

        $owners = $payload['owners'] ?? [];
        $roadmap->owners = array_values(array_filter(array_map('strval', is_array($owners) ? $owners : [])));

        $deps = $payload['dependencies'] ?? [];
        $roadmap->dependencies = array_values(array_filter(array_map('strval', is_array($deps) ? $deps : [])));

        $tags = $payload['tags'] ?? [];
        $roadmap->tags = array_values(array_filter(array_map('strval', is_array($tags) ? $tags : [])));

        $initiatives = [];
        foreach (($payload['initiatives'] ?? []) as $initiative) {
            if (is_array($initiative)) {
                $initiatives[] = Initiative::fromArray($initiative);
            }
        }
        $roadmap->initiatives = $initiatives;

        return $roadmap;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function stage(): int
    {
        return $this->stage;
    }

    /**
     * @return string[]
     */
    public function owners(): array
    {
        return $this->owners;
    }

    /**
     * @return string[]
     */
    public function dependencies(): array
    {
        return $this->dependencies;
    }

    /**
     * @return string[]
     */
    public function tags(): array
    {
        return $this->tags;
    }

    /**
     * @return Initiative[]
     */
    public function initiatives(): array
    {
        return $this->initiatives;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'stage' => $this->stage,
            'owners' => $this->owners,
            'dependencies' => $this->dependencies,
            'tags' => $this->tags,
            'initiatives' => array_map(static fn (Initiative $initiative) => $initiative->toArray(), $this->initiatives),
        ];
    }
}
