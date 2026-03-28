<?php

class Room implements JsonSerializable {
private $id;
private $name;
private $capacity;
private $type;
private $active;
private $created_at;
private $updated_at;

public function getId(): ?int {
    return $this->id;
}

public function setId(?int $id): void {
    $this->id = $id;
}

public function getName(): ?string {
    return $this->name;
}

public function setName(?string $name): void {
    $this->name = $name;
}

public function getCapacity(): ?int {
    return $this->capacity;
}

public function setCapacity(?int $capacity): void {
    $this->capacity = $capacity;
}

public function getType(): ?string {
    return $this->type;
}

public function setType(?string $type): void {
    $this->type = $type;
}

public function getActive(): ?bool {
    return $this->active;
}

public function setActive(?bool $active): void {
    $this->active = $active;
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

public function jsonSerialize(): mixed {
        return [
            'id'       => $this->id,
            'name'     => $this->name,
            'capacity' => $this->capacity,
            'type'     => $this->type,
            'active'   => $this->active
        ];
    }

}