<?php
require_once __DIR__ . '/../models/Room.php';

class RoomRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function add(Room $room): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO rooms (name, capacity, type, active) VALUES (:name, :capacity, :type, :active)'
        );
        $stmt->execute([
            'name'     => $room->getName(),
            'capacity' => $room->getCapacity(),
            'type'     => $room->getType(),
            'active'   => $room->isActive() ? 1 : 0,
        ]);
    }

    public function findAll(): array {
        $stmt = $this->pdo->prepare('SELECT * FROM rooms WHERE active = 1 ORDER BY name');
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($r) => new Room(
            $r['id'], $r['name'], $r['capacity'], $r['type'], (bool) $r['active']
        ), $rows);
    }

    public function findById(int $id): ?Room {
        $stmt = $this->pdo->prepare('SELECT * FROM rooms WHERE id = :id AND active = 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new Room($row['id'], $row['name'], $row['capacity'], $row['type'], (bool) $row['active']);
    }

    public function update(Room $room): void {
        $stmt = $this->pdo->prepare(
            'UPDATE rooms SET name=:name, capacity=:capacity, type=:type, active=:active, updated_at=NOW()
             WHERE id=:id'
        );
        $stmt->execute([
            'name'     => $room->getName(),
            'capacity' => $room->getCapacity(),
            'type'     => $room->getType(),
            'active'   => $room->isActive() ? 1 : 0,
            'id'       => $room->getId(),
        ]);
    }

    // Soft delete : on désactive la salle sans supprimer les séances existantes
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare('UPDATE rooms SET active = 0, updated_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
