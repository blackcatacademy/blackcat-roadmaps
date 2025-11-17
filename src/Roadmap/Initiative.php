<?php

declare(strict_types=1);

namespace BlackCat\Roadmaps\Roadmap;

final class Initiative
{
    private string $id;
    private string $title;
    private string $status;
    private string $window;
    /** @var string[] */
    private array $dependencies;

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $initiative = new self();
        $initiative->id = (string) ($payload['id'] ?? '');
        $initiative->title = (string) ($payload['title'] ?? $initiative->id);
        $initiative->status = (string) ($payload['status'] ?? 'planned');
        $initiative->window = (string) ($payload['window'] ?? '');
        $deps = $payload['dependencies'] ?? [];
        $initiative->dependencies = array_values(array_map('strval', is_array($deps) ? $deps : []));

        return $initiative;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function status(): string
    {
        return $this->status;
    }

    public function window(): string
    {
        return $this->window;
    }

    /**
     * @return string[]
     */
    public function dependencies(): array
    {
        return $this->dependencies;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'status' => $this->status,
            'window' => $this->window,
            'dependencies' => $this->dependencies,
        ];
    }
}
