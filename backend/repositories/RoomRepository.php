<?php

require_once __DIR__ . '/../models/Room.php';

class RoomRepository {
private $pdo ;
public function __construct () {
global $pdo ;
$this -> pdo = $pdo ;
}
public function getAll () {
$stmt = $this->pdo->query("SELECT * FROM rooms WHERE active = 1");
return $stmt->fetchAll(PDO::FETCH_CLASS, "Room");
}
public function add ( Room $room ) {
$stmt = $this ->pdo -> prepare (" INSERT INTO rooms (name, capacity, type,
active) VALUES (? , ? , ?, ?)");
$stmt -> execute ([
$room ->getName(),
$room ->getCapacity(),
$room ->getType(),
$room ->getActive(),
]);
}

public function find(int $id): ?Room {
    $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE id = ? AND active = 1");
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Room');
    $room = $stmt->fetch();
    return $room ?: null;
}

public function delete(int $id): bool {
    $stmt = $this->pdo->prepare("UPDATE rooms SET active = 0 WHERE id = ?");
    return $stmt->execute([$id]);
}

public function update(Room $room): bool {
    $stmt = $this->pdo->prepare("
        UPDATE rooms 
        SET name = ?, capacity = ?, type = ?, active = ? 
        WHERE id = ?
    ");
    return $stmt->execute([
        $room->getName(),
        $room->getCapacity(),
        $room->getType(),
        $room->getActive() ?? 1,
        $room->getId()
    ]);
}
}

?>