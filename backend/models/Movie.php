<?php

class Movie {
    private ?int $id;
    private string $title;
    private string $description;
    private int $duration;
    private int $releaseYear;
    private string $genre;
    private string $director;

    public function __construct(
        ?int $id,
        string $title,
        string $description,
        int $duration,
        int $releaseYear,
        string $genre,
        string $director
    ) {
        $this->id          = $id;
        $this->title       = $title;
        $this->description = $description;
        $this->duration    = $duration;
        $this->releaseYear = $releaseYear;
        $this->genre       = $genre;
        $this->director    = $director;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getDuration(): int { return $this->duration; }
    public function getReleaseYear(): int { return $this->releaseYear; }
    public function getGenre(): string { return $this->genre; }
    public function getDirector(): string { return $this->director; }
}
