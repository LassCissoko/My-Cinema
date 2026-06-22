<?php

class Screening {
    private ?int $id;
    private int $movie_id;
    private int $room_id;
    private string $start_time;

    public function __construct(?int $id, int $movie_id, int $room_id, string $start_time) {
        $this->id = $id;
        $this->movie_id = $movie_id;
        $this->room_id = $room_id;
        $this->start_time = $start_time;
    }

    public function getId(): ?int { return $this->id; }
    public function getMovieId(): int { return $this->movie_id; }
    public function getRoomId(): int { return $this->room_id; }
    public function getStartTime(): string { return $this->start_time; }
}
