CREATE DATABASE IF NOT EXISTS blog_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_mvc;

DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS sections;

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO articles (titre, contenu) VALUES
('Introduction à PHP MVC', 'Le pattern MVC sépare les données, la logique métier et l''affichage.'),
('Découvrir MySQL avec PDO', 'PDO permet d''exécuter des requêtes SQL sécurisées en PHP.');
