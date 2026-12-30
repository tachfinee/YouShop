CREATE DATABASE youshop;

USE youshop;

CREATE TABLE categorie (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
);

CREATE TABLE produit ( 
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prix INT CHECK (prix > 0),
    image VARCHAR(255),
    description VARCHAR(255) NOT NULL,
    quantite INT CHECK (quantite >= 0),
    categorie_id INT NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
    
)

CREATE TABLE tag (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL
)

CREATE TABLE contient(
    produit_id INT,
    tag_id INT,
    PRIMARY KEY (produit_id,tag_id),
    FOREIGN KEY (produit_id) REFERENCES produit(id),
    FOREIGN KEY (tag_id) REFERENCES tag(id)
)

INSERT INTO categorie (nom) VALUES
('Ordinateurs'),
('Téléphones'),
('Accessoires'),
('Écrans'),
('Périphériques');

INSERT INTO tag (nom) VALUES
('Promotion'),
('Nouveau'),
('Populaire'),
('Gaming'),
('Professionnel'),
('Sans fil'),
('Bluetooth'),
('Apple'),
('Samsung'),
('Meilleure vente');

INSERT INTO produit (nom, prix, image, description, quantite, categorie_id) VALUES
('HP Pavilion 15', 7500, 'hp.jpg', 'Ordinateur portable HP Core i5', 10, 1),
('Dell Latitude 5420', 8200, 'dell.jpg', 'Ordinateur portable professionnel', 5, 1),
('MacBook Air M2', 12000, 'macbook.jpg', 'Ordinateur Apple avec puce M2', 7, 1),
('Samsung Galaxy S24', 9500, 'samsung.jpg', 'Smartphone Samsung 256 Go', 15, 2),
('iPhone 15', 11000, 'iphone.jpg', 'Smartphone Apple 128 Go', 8, 2),
('Xiaomi Redmi Note 13', 2500, 'xiaomi.jpg', 'Smartphone Xiaomi performant', 20, 2),
('Souris Logitech M185', 150, 'souris.jpg', 'Souris sans fil Logitech', 30, 3),
('Clavier mécanique', 450, 'clavier.jpg', 'Clavier mécanique RGB', 12, 3),
('Écran Samsung 27 pouces', 2200, 'ecran.jpg', 'Écran Full HD 27 pouces', 6, 4),
('Écran LG UltraWide', 3500, 'lg.jpg', 'Écran professionnel UltraWide', 4, 4),
('Casque JBL', 600, 'jbl.jpg', 'Casque audio Bluetooth', 18, 5),
('Webcam Logitech C920', 850, 'webcam.jpg', 'Webcam Full HD', 9, 5);

INSERT INTO contient (produit_id, tag_id) VALUES
(1, 3),
(1, 5),
(2, 5),
(3, 2),
(3, 8),
(4, 2),
(4, 9),
(5, 8),
(5, 3),
(6, 1),
(7, 6),
(7, 10),
(8, 4),
(8, 3),
(9, 5),
(10, 4),
(11, 7),
(11, 6),
(12, 3);



ALTER TABLE contient 
DROP CONSTRAINT contient_ibfk_1;

ALTER TABLE contient 
ADD CONSTRAINT contient_ibfk_1 
FOREIGN KEY (produit_id) REFERENCES produit(id)
ON DELETE CASCADE;


