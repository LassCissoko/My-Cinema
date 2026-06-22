<?php
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../repositories/RoomRepository.php';

class RoomController {
    private RoomRepository $repository;

    public function __construct(RoomRepository $repository) {
        $this->repository = $repository;
    }

    public function list(): void {
        $rooms = $this->repository->findAll();

        $data = array_map(fn(Room $r) => [
            'id'       => $r->getId(),
            'name'     => $r->getName(),
            'capacity' => $r->getCapacity(),
            'type'     => $r->getType(),
            'active'   => $r->isActive(),
        ], $rooms);

        echo json_encode($data);
    }

    public function get(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        $room = $this->repository->findById($id);
        if (!$room) { $this->error('Salle introuvable.', 404); return; }

        echo json_encode([
            'id'       => $room->getId(),
            'name'     => $room->getName(),
            'capacity' => $room->getCapacity(),
            'type'     => $room->getType(),
            'active'   => $room->isActive(),
        ]);
    }

    public function add(): void {
        $body = $this->getBody();

        $name     = trim($body['name'] ?? '');
        $capacity = isset($body['capacity']) ? (int) $body['capacity'] : 0;
        $type     = trim($body['type'] ?? '');
        $active   = isset($body['active']) ? (bool) $body['active'] : true;

        if (!$name || !$capacity || !$type) {
            $this->error('Nom, capacité et type sont obligatoires.', 400);
            return;
        }

        $room = new Room(null, $name, $capacity, $type, $active);
        $this->repository->add($room);
        http_response_code(201);
        echo json_encode(['success' => true, 'message' => 'Salle créée.']);
    }

    public function update(): void {
        $id   = isset($_GET['id']) ? (int) $_GET['id'] : null;
        $body = $this->getBody();

        if (!$id) { $this->error('ID manquant.', 400); return; }

        $existing = $this->repository->findById($id);
        if (!$existing) { $this->error('Salle introuvable.', 404); return; }

        $name     = trim($body['name'] ?? '');
        $capacity = isset($body['capacity']) ? (int) $body['capacity'] : 0;
        $type     = trim($body['type'] ?? '');
        $active   = isset($body['active']) ? (bool) $body['active'] : true;

        if (!$name || !$capacity || !$type) {
            $this->error('Nom, capacité et type sont obligatoires.', 400);
            return;
        }

        $room = new Room($id, $name, $capacity, $type, $active);
        $this->repository->update($room);
        echo json_encode(['success' => true, 'message' => 'Salle mise à jour.']);
    }

    public function delete(): void {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        if (!$id) { $this->error('ID manquant.', 400); return; }

        $this->repository->delete($id);
        echo json_encode(['success' => true, 'message' => 'Salle désactivée.']);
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
