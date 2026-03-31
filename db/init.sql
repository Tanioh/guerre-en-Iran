CREATE DATABASE IF NOT EXISTS guerre_iran;
USE guerre_iran;

DROP TABLE IF EXISTS images;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users_bo;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE users_bo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash CHAR(64) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    article_date DATE NOT NULL,
    content TEXT NOT NULL,
    category_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    alt_text VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    url VARCHAR(255) NOT NULL,
    alt VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image_date DATE NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);

INSERT INTO categories (name, slug) VALUES
('Timeline', 'timeline'),
('Nucleaire', 'nucleaire'),
('Victimes', 'victimes'),
('Economie', 'economie'),
('Patrimoine', 'patrimoine'),
('Frappes', 'frappes'),
('Impacts', 'impacts');

INSERT INTO users_bo (username, password_hash) VALUES
('admin', SHA2('admin123', 256));

INSERT INTO articles (title, slug, article_date, content, category_id, image_url, alt_text, created_at) VALUES
(
    'Guerre Iran 2026 : Chronologie des evenements majeurs',
    'guerre-iran-2026',
    '2026-03-30',
    'Le 28 fevrier 2026 marque le debut du conflit avec les operations Epic Fury (Etats-Unis) et Roaring Lion (Israel). En 12 heures, 900 frappes ciblent missiles, nucleaire, defense et leadership. En mars, les frappes se poursuivent sur Teheran, Isfahan, Natanz, Arak et Bandar Abbas. Fin mars, Washington annonce plus de 11 000 cibles frappees, 70% des lanceurs iraniens neutralises et des capacites industrielles militaires fortement degradees. Au 30 mars 2026, la guerre se poursuit et les negociations restent bloquees.',
    (SELECT id FROM categories WHERE slug = 'timeline' LIMIT 1),
    'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80',
    'Carte et chronologie de la guerre en Iran 2026',
    NOW()
),
(
    'Frappes nucleaires et reponses iraniennes en 2026',
    'frappes-nucleaires',
    '2026-03-29',
    'Les frappes US-Israel visent des sites sensibles comme Natanz, Khondab et Yazd, dans une logique de neutralisation du programme nucleaire et des capacites missiles. L Iran repond par des vagues de missiles et drones, avec des tirs quotidiens annonces entre 5 et 11 vagues selon les periodes. Les tensions regionales s etendent au Golfe, avec des activites des proxys, dont Hezbollah et Houthis, et une pression accrue autour du detroit d Ormuz.',
    (SELECT id FROM categories WHERE slug = 'nucleaire' LIMIT 1),
    'https://images.unsplash.com/photo-1517971129774-8a2b38fa128e?auto=format&fit=crop&w=1200&q=80',
    'Frappes sur Natanz 2026',
    NOW()
),
(
    'Bilan victimes et impacts economiques regionaux',
    'bilan-victimes',
    '2026-03-30',
    'Le bilan humain provisoire mentionne plus de 2000 morts en Iran (civils et militaires) et au moins 19 morts en Israel, avec des milliers de blesses. Les degats touchent universites, hopitaux, energie et industrie. Des dommages concernent aussi le patrimoine culturel, dont des zones classees UNESCO comme Naqsh-e Jahan et la Shah Mosque. Sur le plan economique, le conflit provoque un choc petrolier, la hausse des prix de l energie et des perturbations du trafic maritime regional.',
    (SELECT id FROM categories WHERE slug = 'impacts' LIMIT 1),
    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
    'Degats Shah Mosque Isfahan',
    NOW()
);

INSERT INTO images (article_id, url, alt, description, image_date, created_at) VALUES
(
    (SELECT id FROM articles WHERE slug = 'guerre-iran-2026' LIMIT 1),
    'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80',
    'Chronologie de la guerre en Iran 2026',
    'Illustration utilisee pour la timeline principale du conflit.',
    '2026-03-30',
    NOW()
),
(
    (SELECT id FROM articles WHERE slug = 'frappes-nucleaires' LIMIT 1),
    'https://images.unsplash.com/photo-1517971129774-8a2b38fa128e?auto=format&fit=crop&w=1200&q=80',
    'Frappes sur Natanz 2026',
    'Image associee a l article sur les frappes nucleaires et reponses iraniennes.',
    '2026-03-29',
    NOW()
),
(
    (SELECT id FROM articles WHERE slug = 'bilan-victimes' LIMIT 1),
    'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
    'Degats Shah Mosque Isfahan',
    'Image associee au bilan humain, patrimonial et economique.',
    '2026-03-30',
    NOW()
);
