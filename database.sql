CREATE DATABASE IF NOT EXISTS blog_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_mvc;

CREATE TABLE IF NOT EXISTS sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    section_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
);

INSERT INTO sections (nom) VALUES
('Technologie'),
('Développement Web'),
('Base de données');

INSERT INTO articles (titre, contenu, section_id) VALUES
('Introduction à PHP MVC', 'Le pattern MVC sépare les données, la logique métier et l''affichage.', 2),
('Découvrir MySQL avec PDO', 'PDO permet d''exécuter des requêtes SQL sécurisées en PHP.', 3);
