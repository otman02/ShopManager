CREATE DATABASE IF NOT EXISTS shopmanager CHARACTER SET utf8mb4;

USE shopmanager;


CREATE TABLE IF NOT EXIStS categories(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(255),
    description VARCHAR(1000)
);



CREATE TABLE IF NOT EXIStS produits(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    reference VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    prix DECIMAL(10,2) NOT NULL ,
    quantite INT NOT NULL  ,
    description VARCHAR(1000),
    categorie_id INT NOT NULL ,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) 
    
);

CREATE TABLE IF NOT EXIStS tages(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(255)

);

CREATE TABLE IF NOT EXIStS tage_produit(
    id_produit  INT NOT  NULL,  
    id_tage  INT NOT  NULL,  
    PRIMARY KEY (id_produit,id_tage),
    FOREIGN KEY (id_produit) REFERENCES produits(id),
    FOREIGN KEY (id_tage) REFERENCES tages(id)

);


INSERT INTO categories (nom, description) VALUES
('Vetements', 'Tshirts, pulls et pantalons'),
('Chaussures', 'Baskets, bottines et sandales'),
('Accessoires', 'Sacs, casquettes et ceintures'),
('electronique', 'Écouteurs, montres et gadgets');



INSERT INTO produits (reference, nom, prix, quantite, description, categorie_id) VALUES
('VET01', 'T-shirt coton', 15.00, 50, 'T-shirt basique en coton bio', 1),
('VET02', 'Pull en laine', 45.90, 20, 'Pull chaud pour l''hiver', 1),
('VET03', 'Jean slim', 39.99, 35, 'Jean coupe slim, bleu foncé', 1),
('VET04', 'Veste imperméable', 79.00, 15, 'Veste légère et imperméable', 1),
('CHA01', 'Baskets running', 65.00, 30, 'Baskets légères pour la course', 2),
('CHA02', 'Sandales été', 24.50, 40, 'Sandales confortables', 2),
('CHA03', 'Bottines cuir', 89.00, 12, 'Bottines en cuir véritable', 2),
('ACC01', 'Casquette', 12.00, 60, 'Casquette réglable', 3),
('ACC02', 'Sac à dos', 34.90, 25, 'Sac à dos 20L avec poche ordinateur', 3),
('ACC03', 'Ceinture cuir', 19.90, 45, 'Ceinture en cuir noir', 3),
('ELE01', 'Écouteurs sans fil', 59.00, 18, 'Écouteurs Bluetooth avec étui', 4),
('ELE02', 'Montre connectée', 120.00, 10, 'Suivi sportif et notifications', 4);

INSERT INTO tages (nom) VALUES
('Promo'),('Nouveau'),('Populaire'),('Ete'),('Hiver'),('Unisexe');

INSERT INTO tage_produit (id_produit, id_tage) VALUES
(1, 1), (1, 4), (1, 6),
(2, 5), (2, 3),
(3, 3), (3, 6),
(4, 2), (4, 5),
(5, 3), (5, 2),
(6, 4), (6, 1),
(7, 5),
(8, 4), (8, 6),
(9, 3), (9, 6),
(10, 1),
(11, 2), (11, 3),
(12, 2);







