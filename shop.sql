CREATE DATABASE IF NOT EXISTS shopmanager CHARACTER SET utf8mb4;

USE shopmanager;


CREATE TABLE IF NOT EXIStS categories(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom VARCHAR(255),
    description VARCHAR(1000)
);



CREATE TABLE IF NOT EXIStS produits(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    reference VARCHAR(255) NOT NULL UNIQUE,
    nom VARCHAR(255) NOT NULL,
    prix DECIMAL(10,2) NOT NULL ,
    quantite INT NOT NULL  ,
    image  VARBINARY(555) NOT NULL,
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


INSERT  IGNORE INTO categories (nom, description) VALUES
('Vetements', 'Tshirts, pulls et pantalons'),
('Chaussures', 'Baskets, bottines et sandales'),
('Accessoires', 'Sacs, casquettes et ceintures'),
('electronique', 'Ecouteurs, montres et gadgets');



INSERT  IGNORE INTO produits (reference, nom, prix, quantite,image, description, categorie_id) VALUES
('VET01', 'T-shirt coton', 15.00, 50,"https://i.pinimg.com/736x/2a/a1/ef/2aa1ef87afb9f06fec1e46a09a5c9e2e.jpg", 'T-shirt basique en coton bio', 1),
('VET02', 'Pull en laine', 45.90, 20,"https://i.pinimg.com/736x/3a/73/b8/3a73b893739e0857df81f0b1a08bf9f6.jpg", "Pull chaud pour l'hiver", 1),
('VET03', 'Jean slim', 39.99, 35,"https://i.pinimg.com/1200x/42/a0/3c/42a03c8201c2b1b27d1b92cd5143cdec.jpg", 'Jean coupe slim, bleu fonce', 1),
('VET04', 'Veste impermeable', 79.00, 15,"https://i.pinimg.com/1200x/17/d1/9a/17d19ae4609965bb1c9b8ef312ef4023.jpg", 'Veste legere et impermeable', 1),
('CHA01', 'Baskets running', 65.00, 30,"https://i.pinimg.com/1200x/d2/6d/1b/d26d1ba760d2f57f6937748a97a6f025.jpg", 'Baskets legeres pour la course', 2),
('CHA02', 'Sandales ete', 24.50, 40,"https://i.pinimg.com/1200x/54/2b/84/542b84b6de79936c2d5cbc884f136b1e.jpg", 'Sandales confortables', 2),
('CHA03', 'Bottines cuir', 89.00, 12, "https://i.pinimg.com/736x/1d/5b/07/1d5b0719237663b5f81c48c40ae8d9ed.jpg", 'Bottines en cuir veritable', 2),
('ACC01', 'Casquette', 12.00, 60,"https://i.pinimg.com/736x/4b/98/63/4b986320847ee183a34de06ecf7c52c4.jpg", 'Casquette reglable', 3),
('ACC02', 'Sac a dos', 34.90, 25,"https://i.pinimg.com/1200x/20/2f/15/202f15a6211d6e8111a79a7902092d97.jpg", 'Sac a dos 20L avec poche ordinateur', 3),
('ACC03', 'Ceinture cuir', 19.90, 45,"https://i.pinimg.com/736x/45/02/f3/4502f3d9f71bef6efefb2d11f80423cf.jpg", 'Ceinture en cuir noir', 3),
('ELE01', 'Ecouteurs sans fil', 59.00, 18,"https://i.pinimg.com/736x/c6/9d/56/c69d56dfa749e8daf1ed8da150ca67f2.jpg", 'Ecouteurs Bluetooth avec etui', 4),
('ELE02', 'Montre connectee', 120.00, 10,"https://i.pinimg.com/736x/84/7d/53/847d5324b70ab15baf0d9ee1ac6ca646.jpg" ,'Suivi sportif et notifications', 4);

INSERT INTO tages (nom) VALUES
('Promo'),('Nouveau'),('Populaire'),('Ete'),('Hiver'),('Unisexe');

INSERT  IGNORE INTO tage_produit (id_produit, id_tage) VALUES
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



ALTER TABLE produits MODIFY image VARCHAR(255) NOT NULL ;


DELETE FROM produits WHERE ID>12;










