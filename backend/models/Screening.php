<?php

class Screening implements JsonSerializable {
private $id;
private $movie_id;
private $room_id;
private $start_time;
private $created_at;
public $movie_title; 
public $room_name;
public $room_type;

public function getId(): ?int {
    return $this->id;
}

public function getMovie_id(): ?int {
    return $this->movie_id;
}

public function setMovie_id(?int $movie_id): void 
{
    $this->movie_id = $movie_id;
}

public function getRoom_id(): ?int {
    return $this->room_id;
}

public function setRoom_id(?int $room_id): void 
{
    $this->room_id = $room_id;
}

public function getStart_time(): ?string {
    return $this->start_time;
}

public function setStart_time(?string  $start_time): void {
    $this->start_time = $start_time;
}

public function getCreated_at(): ?string {
    return $this->created_at;
}

public function setCreated_at(?string $created_at): void {
    $this->created_at = $created_at;
}

public function jsonSerialize(): mixed {
        return [
            'id'          => $this->id,
            'movie_id'    => $this->movie_id,
            'room_id'     => $this->room_id,
            'start_time'  => $this->start_time,
            'movie_title' => $this->movie_title,
            'room_name'   => $this->room_name,
            'room_type'   => $this->room_type
        ];
    }

}