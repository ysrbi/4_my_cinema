<?php
require_once __DIR__ . '/../repositories/RoomRepository.php';
require_once __DIR__ . '/../repositories/ScreeningRepository.php';

class RoomService {
    private $roomRepository;
    private $screeningRepository;

    public function __construct() {
        $this->roomRepository = new RoomRepository();
        $this->screeningRepository = new ScreeningRepository();
    }

    public function getAllRooms() {
        return $this->roomRepository->getAll();
    }

    public function getRoomById(int $id) {
        return $this->roomRepository->find($id);
    }

    public function createRoom(Room $room) {
    return $this->roomRepository->add($room);
    }

    public function updateRoom(Room $room) {
        return $this->roomRepository->update($room);
    }

     public function deleteRoom(int $id) {
    $success = $this->roomRepository->delete($id);

    
    if ($success) {
        $this->screeningRepository->deleteByRoom($id);
    }

    return ["success" => $success];
}
}