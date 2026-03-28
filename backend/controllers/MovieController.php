<?php

require_once __DIR__ . '/../services/MovieService.php';
require_once __DIR__ . '/../models/Movie.php';

class MovieController {
    private $movieService;
    
    public function __construct() {
        $this->movieService = new MovieService();
    }

    public function list() {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json');
        try {
            $movies = $this->movieService->getAllMovies();
            echo json_encode($movies);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        exit;
    }

    public function create() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!$data) {
            echo json_encode(["success" => false, "message" => "Données invalides"]);
            exit;
        }

        $movie = new Movie();
        $movie->setTitle($data['title']);
        $movie->setDuration((int)$data['duration']);
        $movie->setDescription($data['description'] ?? '');
        $movie->setRelease_year((int)$data['release_year']);
        $movie->setGenre($data['genre']);
        $movie->setDirector($data['director']);
        $movie->setImage($data['image'] ?? '');

        $success = $this->movieService->createMovie($movie);
        echo json_encode(["success" => $success]);
        exit;
    }

    public function delete() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        try {
            $id = $_GET['id'] ?? null;
            if (!$id) throw new Exception("ID du film manquant.");

            $this->movieService->deleteMovie((int)$id);
            echo json_encode(["success" => true, "message" => "Le film a été supprimé."]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => $e->getMessage()]);
        }
        exit;
    }

    public function update() {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        if (isset($data['id'])) {
            $movie = new Movie();
            $movie->setId((int)$data['id']);
            $movie->setTitle($data['title']);
            $movie->setGenre($data['genre']);
            $movie->setDirector($data['director']);
            $movie->setDescription($data['description'] ?? '');
            $movie->setDuration((int)$data['duration']);
            $movie->setRelease_year((int)$data['release_year']);
            $movie->setImage($data['image'] ?? '');

            $success = $this->movieService->updateMovie($movie);
            echo json_encode(["success" => $success]);
        } else {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "ID manquant"]);
        }
        exit;
    }

    public function show(int $id) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        $movie = $this->movieService->getMovieById($id);
        
        if ($movie) {
            echo json_encode($movie);
        } else {
            http_response_code(404);
            echo json_encode(["message" => "Film non trouvé"]);
        }
        exit;
    }
}