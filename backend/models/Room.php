<?php

class Room {
    private ?int $id;
    private string $name;
    private int $capacity;
    private string $type;
    private bool $active;

    public function __construct(?int $id, string $name, int $capacity, string $type, bool $active) {
        $this->id = $id;
        $this->name = $name;
        $this->capacity = $capacity;
        $this->type = $type;
        $this->active = $active;
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getCapacity(): int { return $this->capacity; }
    public function getType(): string { return $this->type; }
    public function isActive(): bool { return $this->active; }
}
