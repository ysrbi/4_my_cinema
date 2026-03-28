-- VERIFICATION SI EXISTANT
DROP DATABASE IF EXISTS cinema_db;
CREATE DATABASE cinema_db;
USE cinema_db;

-- CREATION TABLE
CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR (255) NOT NULL,
    description TEXT,
    duration INT,
    release_year INT,
    genre VARCHAR(100),
    director VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ALTER TABLE movies ADD COLUMN image LONGTEXT;
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    type VARCHAR (10),
    active TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Soft delete flag',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE screenings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    room_id INT NOT NULL,
    start_time DATETIME NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_room FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
    CONSTRAINT fk_movie FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);


INSERT INTO movies (title, description, duration, release_year, genre, director) VALUES 
('Inception', 'Braquage dans les rêves.', 148, 2010, 'Sci-Fi', 'Christopher Nolan'),
('Interstellar', 'Voyage à travers un trou de ver.', 169, 2014, 'Sci-Fi', 'Christopher Nolan'),
('The Dark Knight', 'Batman affronte le Joker.', 152, 2008, 'Action', 'Christopher Nolan');
INSERT INTO movies (title, description, duration, release_year, genre, director) 
VALUES ('Avatar', 'Un marine paraplégique envoyé sur la lune Pandora.', 162, 2009, 'Sci-Fi', 'James Cameron');

INSERT INTO rooms (name, capacity, type, active) VALUES 
('Salle 1 - Prestige', 150, 'IMAX', 1),
('Salle 2 - Standard', 100, 'Standard', 1),
('Salle 3 - 4DX', 80, '4DX', 1);

INSERT INTO screenings (movie_id, room_id, start_time) 
VALUES (1, 1, '2026-02-10 10:00:00');

INSERT INTO screenings (movie_id, room_id, start_time) 
VALUES (2, 1, '2026-02-10 14:30:00');

INSERT INTO screenings (movie_id, room_id, start_time) 
VALUES (1, 2, '2026-02-10 18:00:00');

INSERT INTO screenings (movie_id, room_id, start_time) 
VALUES (3, 1, '2026-02-10 21:00:00');

INSERT INTO screenings (movie_id, room_id, start_time) 
VALUES (2, 2, '2026-02-11 14:00:00');
