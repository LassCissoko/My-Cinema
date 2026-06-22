<?php
require_once __DIR__ . '/../models/Movie.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';

class MovieController {
    private MovieRepository $repository;

    public function __construct(MovieRepository $repository) {
        $this->repository = $repository;
    }

    public function list(): void {
        $page  = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $limit = 10;
        $movies = $this->repository->findAll($page, $limit);
        $total  = $this->repository->countAll();

        $data = array_map(fn(Movie $m) => [
            'id'           => $m->getId(),
            'title'        => $m->getTitle(),
            'description'  => $m->getDescription(),
            'duration'     => $m->getDuration(),
            'release_year' => $m->getReleaseYear(),
            'genre'        => $m->getGenre(),
            'director'     => $m->getDirector(),
        ], $movies);

        echo json_encode([
            'data'       => $data,
            'total'      => $total,
            'page'       => $page,
            'totalPages' => (int) ceil($total / $limit),
        ]);
    }

    public function get(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        $movie = $this->repository->findById($id);
        if (!$movie) { $this->error('Film introuvable.', 404); return; }

        echo json_encode([
            'id'           => $movie->getId(),
            'title'        => $movie->getTitle(),
            'description'  => $movie->getDescription(),
            'duration'     => $movie->getDuration(),
            'release_year' => $movie->getReleaseYear(),
            'genre'        => $movie->getGenre(),
            'director'     => $movie->getDirector(),
        ]);
    }

    public function add(): void {
        $body = $this->getBody();

        $title       = trim($body['title'] ?? '');
        $description = trim($body['description'] ?? '');
        $duration    = isset($body['duration']) ? (int) $body['duration'] : 0;
        $releaseYear = isset($body['release_year']) ? (int) $body['release_year'] : 0;
        $genre       = trim($body['genre'] ?? '');
        $director    = trim($body['director'] ?? '');

        if (!$title || !$duration || !$releaseYear) {
            $this->error('Titre, durée et année sont obligatoires.', 400);
            return;
        }

        $movie = new Movie(null, $title, $description, $duration, $releaseYear, $genre, $director);
        $this->repository->add($movie);
        http_response_code(201);
        echo json_encode(['success' => true, 'message' => 'Film ajouté.']);
    }

    public function update(): void {
        $id   = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $body = $this->getBody();

        if (!$id) { $this->error('ID manquant.', 400); return; }

        $existing = $this->repository->findById($id);
        if (!$existing) { $this->error('Film introuvable.', 404); return; }

        $title       = trim($body['title'] ?? '');
        $description = trim($body['description'] ?? '');
        $duration    = isset($body['duration']) ? (int) $body['duration'] : 0;
        $releaseYear = isset($body['release_year']) ? (int) $body['release_year'] : 0;
        $genre       = trim($body['genre'] ?? '');
        $director    = trim($body['director'] ?? '');

        if (!$title || !$duration || !$releaseYear) {
            $this->error('Titre, durée et année sont obligatoires.', 400);
            return;
        }

        $movie = new Movie($id, $title, $description, $duration, $releaseYear, $genre, $director);
        $this->repository->update($movie);
        echo json_encode(['success' => true, 'message' => 'Film mis à jour.']);
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        if ($this->repository->hasScreenings($id)) {
            $this->error('Impossible de supprimer ce film : des séances lui sont associées.', 409);
            return;
        }

        $this->repository->delete($id);
        echo json_encode(['success' => true, 'message' => 'Film supprimé.']);
    }

    private function getBody(): array {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        return is_array($data) ? $data : $_POST;
    }

    private function error(string $message, int $code = 400): void {
        http_response_code($code);
        echo json_encode(['error' => $message]);
    }
}
