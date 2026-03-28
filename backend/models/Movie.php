<?php

class Movie implements JsonSerializable {
private $title;
private $id;
private $description;
private $duration;
private $release_year;
private $genre;
private $director;
private $image;
private $created_at;
private $updated_at;

public function getId(): ?int {
    return $this->id;
}

public function setId(int $id): void {
    $this->id = $id;
}

public function getTitle(): ?string {
    return $this->title;
}

public function setTitle(?string $title): void {
    $this->title = $title;
} 

public function getDescription(): ?string {
    return $this->description;
}

public function setDescription(?string $description): void {
    $this->description = $description;
}

public function getDuration(): ?int {
    return $this->duration;
}

public function setDuration(?int $duration): void {
    $this->duration = $duration;
}

public function getRelease_year(): ?int {
    return $this->release_year;
}

public function setRelease_year(?int $release_year): void {
    $this->release_year = $release_year;
} 

public function getGenre(): ?string {
    return $this->genre;
}

public function setGenre(?string $genre): void {
    $this->genre = $genre;
}

public function getDirector(): ?string {
    return $this->director;
}

public function setDirector(?string $director): void {
    $this->director = $director;
}

public function getCreated_at(): ?string {
    return $this->created_at;
}

public function setCreated_at(?string $created_at): void {
    $this->created_at = $created_at;
}

public function getUpdated_at(): ?string {
    return $this->updated_at;
}

public function setUpdated_at(?string $updated_at): void {
    $this->updated_at = $updated_at;
}

public function getImage(): ?string {
        return $this->image;
    }

    public function setImage(?string $image): void { 
        $this->image = $image; 
    } 

    public function jsonSerialize(): mixed {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'duration' => $this->duration,
            'release_year' => $this->release_year,
            'genre' => $this->genre,
            'director' => $this->director,
            'image' => $this->image
        ];
    }

}

?>