<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS"); 

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/ScreeningController.php';

$request = $_GET['action'] ?? '';

switch ($request) {
    case 'list_movies':
        (new MovieController())->list();
        break;
    case 'create_movie':
        (new MovieController())->create();
        break;
    case 'delete_movie':
        (new MovieController())->delete();
        break;

    case 'update_movie':
    $controller = new MovieController();
    $controller->update();
    break;

    case 'get_movie':
    $id = $_GET['id'] ?? null;
    if ($id) {
        $controller = new MovieController();
        $controller->show((int)$id); 
        }
        break;

    // SALLES
    case 'list_rooms':
    (new RoomController())->list();
    break;
    case 'get_room':
        $id = $_GET['id'] ?? null;
        if ($id) (new RoomController())->show((int)$id);
        break;
    case 'create_room':
        (new RoomController())->create();
        break;
    case 'update_room':
        (new RoomController())->update();
        break;
    case 'delete_room':
        (new RoomController())->delete();
        break;
    // SCREENINGS
    case 'list_screenings':
        (new ScreeningController())->list();
        break;
    case 'create_screening':
        (new ScreeningController())->create();
        break;
    case 'delete_screening':
        (new ScreeningController())->delete();
        break;
    case 'get_screening_data':
        (new ScreeningController())->getFormData();
        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Action not found: " . $request]);
        break;
}