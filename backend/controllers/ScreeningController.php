<?php
require_once __DIR__ . '/../models/Screening.php';
require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';
require_once __DIR__ . '/../repositories/RoomRepository.php';
require_once __DIR__ . '/../services/ScreeningService.php';

class ScreeningController {
    private ScreeningRepository $repository;
    private ScreeningService $service;

    public function __construct(ScreeningRepository $repository, ScreeningService $service) {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function list(): void {
        $rows = $this->repository->findAll();
        echo json_encode($rows);
    }

    public function get(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        $screening = $this->repository->findById($id);
        if (!$screening) { $this->error('Séance introuvable.', 404); return; }

        echo json_encode([
            'id'         => $screening->getId(),
            'movie_id'   => $screening->getMovieId(),
            'room_id'    => $screening->getRoomId(),
            'start_time' => $screening->getStartTime(),
        ]);
    }

    public function add(): void {
        $body = $this->getBody();

        $movieId   = isset($body['movie_id']) ? (int) $body['movie_id'] : 0;
        $roomId    = isset($body['room_id']) ? (int) $body['room_id'] : 0;
        $startTime = trim($body['start_time'] ?? '');

        if (!$movieId || !$roomId || !$startTime) {
            $this->error('Film, salle et horaire sont obligatoires.', 400);
            return;
        }

        $conflict = $this->service->checkConflict($roomId, $startTime, $movieId);
        if ($conflict) {
            $this->error($conflict, 409);
            return;
        }

        $screening = new Screening(null, $movieId, $roomId, $startTime);
        $this->repository->add($screening);
        http_response_code(201);
        echo json_encode(['success' => true, 'message' => 'Séance créée.']);
    }

    public function update(): void {
        $id   = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $body = $this->getBody();

        if (!$id) { $this->error('ID manquant.', 400); return; }

        $existing = $this->repository->findById($id);
        if (!$existing) { $this->error('Séance introuvable.', 404); return; }

        $movieId   = isset($body['movie_id']) ? (int) $body['movie_id'] : 0;
        $roomId    = isset($body['room_id']) ? (int) $body['room_id'] : 0;
        $startTime = trim($body['start_time'] ?? '');

        if (!$movieId || !$roomId || !$startTime) {
            $this->error('Film, salle et horaire sont obligatoires.', 400);
            return;
        }

        $conflict = $this->service->checkConflict($roomId, $startTime, $movieId, $id);
        if ($conflict) {
            $this->error($conflict, 409);
            return;
        }

        $screening = new Screening($id, $movieId, $roomId, $startTime);
        $this->repository->update($screening);
        echo json_encode(['success' => true, 'message' => 'Séance mise à jour.']);
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        $this->repository->delete($id);
        echo json_encode(['success' => true, 'message' => 'Séance supprimée.']);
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
