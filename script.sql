-- Création de la base de données et des tables
CREATE DATABASE IF NOT EXISTS my_cinema CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE my_cinema;

CREATE TABLE movies (
    id           INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(250) NOT NULL,
    description  TEXT,
    duration     INT          NOT NULL,
    release_year INT          NOT NULL,
    genre        VARCHAR(50),
    director     VARCHAR(100),
    created_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE rooms (
    id         INT          NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    capacity   INT          NOT NULL,
    type       VARCHAR(30)  NOT NULL,
    active     BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE screenings (
    id         INT      NOT NULL AUTO_INCREMENT PRIMARY KEY,
    movie_id   INT      NOT NULL,
    room_id    INT      NOT NULL,
    start_time DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (movie_id) REFERENCES movies(id),
    FOREIGN KEY (room_id)  REFERENCES rooms(id)
);

-- Données de démonstration
INSERT INTO movies (title, description, duration, release_year, genre, director) VALUES
('Inception',       'Un voleur s\'infiltre dans les rêves.',              148, 2010, 'Science-fiction', 'Christopher Nolan'),
('Interstellar',    'Des astronautes voyagent au-delà de notre galaxie.', 169, 2014, 'Science-fiction', 'Christopher Nolan'),
('Le Parrain',      'La saga d\'une famille mafieuse américaine.',        175, 1972, 'Drame',           'Francis Ford Coppola'),
('Pulp Fiction',    'Des histoires entrelacées dans le monde du crime.',  154, 1994, 'Thriller',        'Quentin Tarantino'),
('The Dark Knight', 'Batman affronte le Joker à Gotham City.',           152, 2008, 'Action',          'Christopher Nolan');

INSERT INTO rooms (name, capacity, type, active) VALUES
('Salle 1',  120, 'Standard', TRUE),
('Salle 2',  80,  '3D',       TRUE),
('Salle 3',  200, 'IMAX',     TRUE),
('Salle 4',  60,  'Standard', TRUE);

INSERT INTO screenings (movie_id, room_id, start_time) VALUES
(1, 1, '2026-06-25 14:00:00'),
(2, 2, '2026-06-25 17:00:00'),
(3, 3, '2026-06-25 20:00:00'),
(4, 1, '2026-06-26 15:30:00'),
(5, 2, '2026-06-26 19:00:00');
