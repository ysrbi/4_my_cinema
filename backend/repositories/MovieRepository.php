<?php
require_once __DIR__ . '/../models/Movie.php';

class MovieRepository {
    private $pdo;
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM movies"; 
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add(Movie $movie) {
        $sql = "INSERT INTO movies (title, description, duration, release_year, genre, director, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $movie->getTitle(), 
            $movie->getDescription(), 
            $movie->getDuration(),
            $movie->getRelease_year(), 
            $movie->getGenre(), 
            $movie->getDirector(),
            $movie->getImage()
        ]);
    }

    public function find(int $id): ?Movie {
        $stmt = $this->pdo->prepare("SELECT * FROM movies WHERE id = ?");
        $stmt->execute([$id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Movie');
        $movie = $stmt->fetch();
        return $movie ?: null;
    }

    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM movies WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function update(Movie $movie): bool {
        $sql = "UPDATE movies SET title=?, description=?, duration=?, release_year=?, genre=?, director=?, image=? WHERE id=?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $movie->getTitle(), 
            $movie->getDescription(), 
            $movie->getDuration(),
            $movie->getRelease_year(), 
            $movie->getGenre(), 
            $movie->getDirector(), 
            $movie->getImage(),
            $movie->getId()
        ]);
    }
}