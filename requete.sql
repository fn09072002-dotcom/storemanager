
CREATE TABLE clients (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) NOT NULL,
    prenom VARCHAR(30) NOT NULL,
    telephone VARCHAR(20) UNIQUE NOT NULL
);

CREATE TABLE produits (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) UNIQUE NOT NULL,
    prixUnitaire NUMERIC(10,2) NOT NULL,
    qteStock INTEGER NOT NULL DEFAULT 0
);

CREATE TABLE modesPaiement (
    id SERIAL PRIMARY KEY,
    nomMode VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE statutsDette (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(20) UNIQUE NOT NULL
);


CREATE TABLE ventes (
    id SERIAL PRIMARY KEY,
    dateVente TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    client_id INT REFERENCES clients(id),
    modePaiement_id INT REFERENCES modesPaiement(id),
    montantTotal NUMERIC(10,2) NOT NULL,
    montantVerse NUMERIC(10,2) NOT NULL DEFAULT 0
);


CREATE TABLE ligneVente (
    id SERIAL PRIMARY KEY,
    vente_id INT REFERENCES ventes(id) ON DELETE CASCADE,
    produit_id INT REFERENCES produits(id),
    quantite INTEGER NOT NULL,
    prixUnitaire NUMERIC(10,2) NOT NULL
);


CREATE TABLE dettes (
    id SERIAL PRIMARY KEY,
    vente_id INT UNIQUE REFERENCES ventes(id),
    dateCreation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    montantInitial NUMERIC(10,2) NOT NULL,
    statut_id INT REFERENCES statutsDette(id)
);


CREATE TABLE paiements (
    id SERIAL PRIMARY KEY,
    dette_id INT REFERENCES dettes(id) ON DELETE CASCADE,
    datePaiement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    montantVerse NUMERIC(10,2) NOT NULL,
    modePaiement_id INT REFERENCES modesPaiement(id)
);


INSERT INTO modesPaiement (nomMode) VALUES
('Wave'), ('Orange Money'), ('Especes'), ('Virement');

INSERT INTO statutsDette (nom) VALUES
('NON SOLDEE'), ('SOLDEE');

INSERT INTO clients (nom, prenom, telephone) VALUES
('Ndiaye', 'Abdou', '776543210'),
('Diouf', 'Fama', '781234567'),
('Sarr', 'Moussa', '769876543'),
('Diallo', 'Maimouna', '701122334'),
('Cisse', 'Awa', '783332211');

INSERT INTO produits (libelle, prixUnitaire, qteStock) VALUES
('Sac de riz 50kg', 25000, 100),
('Carton de savon', 12000, 4),
('Bidon d''huile 5L', 8000, 5),
('Carton de lait', 15000, 3),
('Paquet de sucre 1kg', 1000, 200);

INSERT INTO ventes (dateVente, client_id, modePaiement_id, montantTotal, montantVerse) VALUES
('2026-08-01 10:30:00',
 (SELECT id FROM clients WHERE telephone = '776543210'),
 (SELECT id FROM modesPaiement WHERE nomMode = 'Wave'),
 58000, 58000);

INSERT INTO ventes (dateVente, client_id, modePaiement_id, montantTotal, montantVerse) VALUES
('2026-08-07 21:48:00',
 (SELECT id FROM clients WHERE telephone = '781234567'),
 (SELECT id FROM modesPaiement WHERE nomMode = 'Orange Money'),
 44000, 10000);

INSERT INTO ventes (dateVente, client_id, modePaiement_id, montantTotal, montantVerse) VALUES
('2026-08-07 22:48:00',
 (SELECT id FROM clients WHERE telephone = '769876543'),
 (SELECT id FROM modesPaiement WHERE nomMode = 'Wave'),
 74000, 24000);

INSERT INTO ventes (dateVente, client_id, modePaiement_id, montantTotal, montantVerse) VALUES
('2026-08-07 23:48:00',
 (SELECT id FROM clients WHERE telephone = '701122334'),
 (SELECT id FROM modesPaiement WHERE nomMode = 'Orange Money'),
 15000, 0);


INSERT INTO ligneVente (vente_id, produit_id, quantite, prixUnitaire) VALUES
((SELECT id FROM ventes WHERE montantTotal = 58000),
 (SELECT id FROM produits WHERE libelle = 'Sac de riz 50kg'), 2, 25000),
((SELECT id FROM ventes WHERE montantTotal = 58000),
 (SELECT id FROM produits WHERE libelle = 'Bidon d''huile 5L'), 1, 8000);

INSERT INTO ligneVente (vente_id, produit_id, quantite, prixUnitaire) VALUES
((SELECT id FROM ventes WHERE montantTotal = 44000),
 (SELECT id FROM produits WHERE libelle = 'Carton de savon'), 3, 12000),
((SELECT id FROM ventes WHERE montantTotal = 44000),
 (SELECT id FROM produits WHERE libelle = 'Bidon d''huile 5L'), 1, 8000);

INSERT INTO ligneVente (vente_id, produit_id, quantite, prixUnitaire) VALUES
((SELECT id FROM ventes WHERE montantTotal = 74000),
 (SELECT id FROM produits WHERE libelle = 'Sac de riz 50kg'), 2, 25000),
((SELECT id FROM ventes WHERE montantTotal = 74000),
 (SELECT id FROM produits WHERE libelle = 'Carton de savon'), 2, 12000);

INSERT INTO ligneVente (vente_id, produit_id, quantite, prixUnitaire) VALUES
((SELECT id FROM ventes WHERE montantTotal = 15000),
 (SELECT id FROM produits WHERE libelle = 'Carton de lait'), 1, 15000);

INSERT INTO dettes (vente_id, dateCreation, montantInitial, statut_id) VALUES
((SELECT id FROM ventes WHERE montantTotal = 44000),
 '2026-08-07 21:48:00', 44000,
 (SELECT id FROM statutsDette WHERE nom = 'NON SOLDEE'));

INSERT INTO dettes (vente_id, dateCreation, montantInitial, statut_id) VALUES
((SELECT id FROM ventes WHERE montantTotal = 74000),
 '2026-08-07 22:48:00', 74000,
 (SELECT id FROM statutsDette WHERE nom = 'NON SOLDEE'));

INSERT INTO dettes (vente_id, dateCreation, montantInitial, statut_id) VALUES
((SELECT id FROM ventes WHERE montantTotal = 15000),
 '2026-08-07 23:48:00', 15000,
 (SELECT id FROM statutsDette WHERE nom = 'NON SOLDEE'));

INSERT INTO paiements (dette_id, datePaiement, montantVerse, modePaiement_id) VALUES
((SELECT id FROM dettes WHERE montantInitial = 44000),
 '2026-08-07 21:48:00', 10000,
 (SELECT id FROM modesPaiement WHERE nomMode = 'Orange Money'));

INSERT INTO paiements (dette_id, datePaiement, montantVerse, modePaiement_id) VALUES
((SELECT id FROM dettes WHERE montantInitial = 74000),
 '2026-08-07 22:48:53', 24000,
 (SELECT id FROM modesPaiement WHERE nomMode = 'Wave'));

