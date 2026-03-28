<?php
require_once __DIR__ . '/../services/RoomService.php';

class RoomController {
    private $roomService;

    public function __construct() {
        $this->roomService = new RoomService();
    }

    public function list() {
        header('Content-Type: application/json');
        $rooms = $this->roomService->getAllRooms();
        echo json_encode($rooms);
    }

     public function create() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!$data) {
            echo json_encode(["success" => false, "message" => "Données invalides"]);
            return;
        }

        $room = new Room();
        $room->setName($data['name']);
        $room->setCapacity((int)$data['capacity']);
        $room->setType($data['type']);
        $room->setActive((int)$data['active']);

        $success = $this->roomService->createRoom($room);
        echo json_encode(["success" => $success]);
    }

    public function delete() {
            header('Content-Type: application/json');
            $id = $_GET['id'] ?? null;

            if ($id) {
                $result = $this->roomService->deleteRoom((int)$id);
                
                if ($result['success']) {
                    echo json_encode(["success" => true]);
                } else {
                    http_response_code(400);
                    echo json_encode([
                        "success" => false, 
                        "message" => "Impossible de supprimer cette salle : elle possède des séances prévues."
                    ]);
                }
                exit;
            }
        }

    public function update() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if (isset($data['id'])) {
            $room = new Room();
            $room->setId((int)$data['id']);
            $room->setName($data['name']);
            $room->setCapacity((int)$data['capacity']);
            $room->setType($data['type']);
            $room->setActive((int)($data['active'] ?? 1));

            $success = $this->roomService->updateRoom($room);
            echo json_encode(["success" => $success]);
        } else {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID manquant"]);
}
        exit;
    }

public function show(int $id) {
    header('Content-Type: application/json');
    $room = $this->roomService->getRoomById($id);
    
    if ($room) {
        echo json_encode($room);
    } else {
        http_response_code(404);
        echo json_encode(["message" => "Salle non trouvée"]);
    }
}
}