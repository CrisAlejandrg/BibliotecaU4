CREATE DATABASE IF NOT EXISTS biblioteca_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca_db;

CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS author (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    nationality VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS book (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    editorial VARCHAR(100) NOT NULL
);  

CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL
);

CREATE TABLE IF NOT EXISTS member (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS loan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    loan_date DATE NOT NULL,
    return_date DATE NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Prestado',
    CONSTRAINT fk_loan_book FOREIGN KEY (book_id) REFERENCES book(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_loan_member FOREIGN KEY (member_id) REFERENCES member(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

INSERT IGNORE INTO user (name, email, phone, password)
VALUES ('Anyu', 'anyu@gmail.com', '1234567890', '$2y$12$g7gK5gw7nipP6QoH.laRb.7VM7nrGNZdicOIOQEUAnJHA.XUbum7O');

INSERT IGNORE INTO author (id, name, nationality) VALUES
(1, 'Gabriel García Márquez', 'Colombiana'),
(2, 'Juan Rulfo', 'Mexicana'),
(3, 'Isabel Allende', 'Chilena');

INSERT IGNORE INTO book (id, title, author, editorial) VALU ES
(1, 'Cien años de soledad', 'Gabriel García Márquez', 'Editorial Sudamericana'),
(2, 'Pedro Páramo', 'Juan Rulfo', 'Fondo de Cultura Económica'),
(3, 'La casa de los espíritus', 'Isabel Allende', 'Plaza & Janés');

INSERT IGNORE INTO category (id, name, description) VALUES
(1, 'Realismo mágico', 'Narrativa con elementos fantásticos integrados en lo cotidiano'),
(2, 'Novela clásica', 'Obras literarias representativas de su época');

INSERT IGNORE INTO member (id, full_name, email, phone, active) VALUES
(1, 'Sofía Mendoza', 'sofia.mendoza@example.com', '7771234567', 1),
(2, 'Carlos Navarro', 'carlos.navarro@example.com', '7779876543', 1);