<?php

require_once __DIR__ . '/../repositories/MovieRepository.php';
require_once __DIR__ . '/../repositories/ScreeningRepository.php';

class MovieService {
    private $movieRepository;
    private $screeningRepository;

   public function __construct() {
        $this->movieRepository = new MovieRepository();
        $this->screeningRepository = new ScreeningRepository();
    }

    public function getAllMovies() {
        return $this->movieRepository->getAll();
    }

    public function getMovieById(int $id) {
        return $this->movieRepository->find($id);
    }

    public function createMovie(Movie $movie) {
        return $this->movieRepository->add($movie);
    }

    public function deleteMovie(int $id) {
        $screenings = $this->screeningRepository->getAll(); 
        
        foreach ($screenings as $s) {
            if (isset($s['movie_id']) && (int)$s['movie_id'] === $id) {
                throw new Exception("Impossible de supprimer : ce film a des séances prévues.");
            }
        }
        
        return $this->movieRepository->delete($id);
    }

    public function updateMovie(Movie $movie): bool {
        return $this->movieRepository->update($movie);
    }
}