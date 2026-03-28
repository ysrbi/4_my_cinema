<?php

require_once __DIR__ . '/../models/Screening.php';

class ScreeningRepository {
private $pdo ;
public function __construct () {
global $pdo ;
$this -> pdo = $pdo ;
}
public function getAll() {
    $sql = "SELECT s.*, m.title as movie_title, r.name as room_name, r.type as room_type 
            FROM screenings s
            JOIN movies m ON s.movie_id = m.id
            JOIN rooms r ON s.room_id = r.id
            ORDER BY s.start_time ASC";
            
    $stmt = $this->pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

public function add ( Screening $screening ) {
$stmt = $this ->pdo -> prepare (" INSERT INTO screenings (movie_id, room_id, start_time) VALUES (? , ? , ?)") ;
$stmt -> execute ([
$screening ->getMovie_id(),
$screening ->getRoom_id(),
$screening ->getStart_time(),
]);
}

public function find(int $id): ?Screening {
    $stmt = $this->pdo->prepare("SELECT * FROM screenings WHERE id = ?");
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Screening');
    $screening = $stmt->fetch();
    return $screening ?: null;
}

public function delete(int $id): bool {
    $stmt = $this->pdo->prepare("DELETE FROM screenings WHERE id = ?");
    return $stmt->execute([$id]);
}

public function deleteByRoom(int $roomId): bool {
    $stmt = $this->pdo->prepare("DELETE FROM screenings WHERE room_id = ?");
    return $stmt->execute([$roomId]);
}

public function update(Screening $screening): bool {
    $stmt = $this->pdo->prepare("
        UPDATE screenings 
        SET movie_id = ?, room_id = ?, start_time = ? WHERE id = ?
    ");
    return $stmt->execute([
        $screening->getMovie_id(),
        $screening->getRoom_id(),
        $screening->getStart_time(),
        $screening->getId()
    ]);
}
}

?>