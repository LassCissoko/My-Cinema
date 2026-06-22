<?php
require_once __DIR__ . '/../models/Screening.php';

class ScreeningRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function add(Screening $screening): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO screenings (movie_id, room_id, start_time) VALUES (:movie_id, :room_id, :start_time)'
        );
        $stmt->execute([
            'movie_id'   => $screening->getMovieId(),
            'room_id'    => $screening->getRoomId(),
            'start_time' => $screening->getStartTime(),
        ]);
    }

    public function findAll(): array {
        $stmt = $this->pdo->prepare(
            'SELECT s.id, s.movie_id, s.room_id, s.start_time,
                    m.title AS movie_title, m.duration AS movie_duration,
                    r.name AS room_name
             FROM screenings s
             JOIN movies m ON s.movie_id = m.id
             JOIN rooms r ON s.room_id = r.id
             ORDER BY s.start_time'
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?Screening {
        $stmt = $this->pdo->prepare('SELECT * FROM screenings WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Screening($row['id'], $row['movie_id'], $row['room_id'], $row['start_time']);
    }

    public function update(Screening $screening): void {
        $stmt = $this->pdo->prepare(
            'UPDATE screenings SET movie_id=:movie_id, room_id=:room_id, start_time=:start_time
             WHERE id=:id'
        );
        $stmt->execute([
            'movie_id'   => $screening->getMovieId(),
            'room_id'    => $screening->getRoomId(),
            'start_time' => $screening->getStartTime(),
            'id'         => $screening->getId(),
        ]);
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM screenings WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    /**
     * Vérifie s'il y a un chevauchement de séance dans la même salle.
     * Prend en compte la durée du film pour détecter les conflits.
     *
     * @param int    $roomId      Salle à vérifier
     * @param string $startTime   Début de la nouvelle séance (datetime)
     * @param int    $duration    Durée du film en minutes
     * @param int    $excludeId   ID de séance à exclure (pour les mises à jour)
     */
    public function hasConflict(int $roomId, string $startTime, int $duration, int $excludeId = 0): bool {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM screenings s
             JOIN movies m ON s.movie_id = m.id
             WHERE s.room_id = :room_id
               AND s.id != :exclude_id
               AND :new_start < DATE_ADD(s.start_time, INTERVAL m.duration MINUTE)
               AND DATE_ADD(:new_start2, INTERVAL :duration MINUTE) > s.start_time'
        );
        $stmt->execute([
            'room_id'    => $roomId,
            'exclude_id' => $excludeId,
            'new_start'  => $startTime,
            'new_start2' => $startTime,
            'duration'   => $duration,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }
}
