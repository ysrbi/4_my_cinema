<?php
require_once __DIR__ . '/../services/ScreeningService.php';
require_once __DIR__ . '/../models/Screening.php';

class ScreeningController {
    private $screeningService;

    public function __construct() {
        $this->screeningService = new ScreeningService();
    }

   public function list() {
    header('Content-Type: application/json');
    $screenings = $this->screeningService->getAllScreenings();
    echo json_encode($screenings);
    exit; 
    }

    public function create() {
        header('Content-Type: application/json');
        try {
            $data = json_decode(file_get_contents("php://input"), true);
            
            $screening = new Screening();
            $screening->setMovie_id($data['movie_id']);
            $screening->setRoom_id($data['room_id']);
            $screening->setStart_time($data['start_time']);

            $this->screeningService->createScreening($screening);
            
            echo json_encode(["success" => true, "message" => "Séance ajoutée avec succès !"]);
        } catch (Exception $e) {
            http_response_code(400); 
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
    }

    public function delete() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? null;
        if ($id) {
            $success = $this->screeningService->deleteScreening((int)$id);
            echo json_encode(["success" => $success]);
        } else {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID manquant"]);
        }
    }

    public function getFormData() {
    header('Content-Type: application/json');
    
    $movieService = new MovieService();
    $roomService = new RoomService();
    
    echo json_encode([
        "movies" => $movieService->getAllMovies(),
        "rooms" => $roomService->getAllRooms()
    ]);
}
}