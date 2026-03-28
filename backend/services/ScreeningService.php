<?php
require_once __DIR__ . '/../repositories/ScreeningRepository.php';
require_once __DIR__ . '/../repositories/MovieRepository.php';

class ScreeningService {
    private $screeningRepository;
    private $movieRepository;

    public function __construct() {
        $this->screeningRepository = new ScreeningRepository();
        $this->movieRepository = new MovieRepository();
    }

    public function getAllScreenings() {
        return $this->screeningRepository->getAll();
    }

    public function createScreening(Screening $newScreening) {
        $movie = $this->movieRepository->find($newScreening->getMovie_id());
        if (!$movie) throw new Exception("Film introuvable.");

        $newStart = new DateTime($newScreening->getStart_time());
        $newEnd = clone $newStart;
        $newEnd->modify("+" . $movie->getDuration() . " minutes");

        $allScreenings = $this->screeningRepository->getAll();
        
        foreach ($allScreenings as $existing) {
            if ((int)$existing['room_id'] === (int)$newScreening->getRoom_id()) {
                
                $existingMovie = $this->movieRepository->find((int)$existing['movie_id']);
                
                $exStart = new DateTime($existing['start_time']);
                $exEnd = clone $exStart;
                $exEnd->modify("+" . $existingMovie->getDuration() . " minutes");

                
                if ($newStart < $exEnd && $newEnd > $exStart) {
                    throw new Exception("Collision : La salle est occupée de " . $exStart->format('H:i') . " à " . $exEnd->format('H:i'));
                }
            }
        }

        return $this->screeningRepository->add($newScreening);
    }

    public function deleteScreening(int $id) {
        return $this->screeningRepository->delete($id);
    }
}