<?php
require_once __DIR__ . '/../models/Movie.php';

class MovieRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function add(Movie $movie): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO movies (title, description, duration, release_year, genre, director)
             VALUES (:title, :description, :duration, :release_year, :genre, :director)'
        );
        $stmt->execute([
            'title'        => $movie->getTitle(),
            'description'  => $movie->getDescription(),
            'duration'     => $movie->getDuration(),
            'release_year' => $movie->getReleaseYear(),
            'genre'        => $movie->getGenre(),
            'director'     => $movie->getDirector(),
        ]);
    }

    public function findAll(int $page = 1, int $limit = 10): array {
        $offset = ($page - 1) * $limit;
        $stmt = $this->pdo->prepare('SELECT * FROM movies ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => new Movie(
            $r['id'], $r['title'], $r['description'],
            $r['duration'], $r['release_year'], $r['genre'], $r['director']
        ), $rows);
    }

    public function countAll(): int {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM movies')->fetchColumn();
    }

    public function findById(int $id): ?Movie {
        $stmt = $this->pdo->prepare('SELECT * FROM movies WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Movie(
            $row['id'], $row['title'], $row['description'],
            $row['duration'], $row['release_year'], $row['genre'], $row['director']
        );
    }

    public function update(Movie $movie): void {
        $stmt = $this->pdo->prepare(
            'UPDATE movies SET title=:title, description=:description, duration=:duration,
             release_year=:release_year, genre=:genre, director=:director, updated_at=NOW()
             WHERE id=:id'
        );
        $stmt->execute([
            'title'        => $movie->getTitle(),
            'description'  => $movie->getDescription(),
            'duration'     => $movie->getDuration(),
            'release_year' => $movie->getReleaseYear(),
            'genre'        => $movie->getGenre(),
            'director'     => $movie->getDirector(),
            'id'           => $movie->getId(),
        ]);
    }

    public function hasScreenings(int $id): bool {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM screenings WHERE movie_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM movies WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
